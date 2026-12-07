<?php

namespace App\Http\Middleware;

use App\Models\VisitorPageView;
use App\Services\VisitorLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogVisitor
{
    public function __construct(private readonly VisitorLogger $logger) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (! $this->logger->shouldLog($request, $response)) {
            return $response;
        }

        $view = $this->logger->record($request);
        if ($view instanceof VisitorPageView) {
            $this->injectBeacon($response, $view);
        }

        return $response;
    }

    private function injectBeacon(Response $response, VisitorPageView $view): void
    {
        if (! method_exists($response, 'getContent') || ! method_exists($response, 'setContent')) {
            return;
        }

        $html = $response->getContent();
        if (! is_string($html)) {
            return;
        }

        $pos = strrpos($html, '</body>');
        if ($pos === false) {
            return;
        }

        $payload = json_encode([
            'url' => route('visitor.pulse'),
            'id' => $view->id,
            'token' => $view->pulseToken(),
        ], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
        $script = <<<HTML
<script>
(function () {
  var pulse = {$payload};
  function token() {
    var match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
  }
  function send(event) {
    var screen = (window.screen && screen.width && screen.height) ? (screen.width + 'x' + screen.height) : '';
    fetch(pulse.url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-XSRF-TOKEN': token()
      },
      credentials: 'same-origin',
      keepalive: true,
      body: JSON.stringify({ id: pulse.id, token: pulse.token, event: event, screen: screen })
    }).catch(function () {});
  }
  send('screen');
  window.addEventListener('pagehide', function () { send('leave'); });
})();
</script>
HTML;
        $response->setContent(substr($html, 0, $pos).$script.substr($html, $pos));
        $response->headers->remove('Content-Length');
    }
}
