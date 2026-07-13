<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. تحويل الـ HTTP إلى HTTPS في بيئة الإنتاج أولاً وقبل أي عمل (Before Middleware)
        if (config('app.env') === 'production' && !$request->secure()) {
            return redirect()->secure($request->getRequestUri());
        }

        // 2. تمرير الريكويست وبناء الـ Response
        $response = $next($request);

        // 3. إزالة الهيدرز الحساسة لمنع الهجمات المعتمدة على فحص السيرفر (Fingerprinting)
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');
        $response->headers->remove('x-turbo-charged-by');

        // 4. إعدادات الحماية الأمنية (Security Headers)
        $response->headers->set('X-Frame-Options', 'deny');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Cross-Origin-Embedder-Policy', 'require-corp');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('X-DNS-Prefetch-Control', 'off');
        $response->headers->set('X-Download-Options', 'noopen');

        // 5. سياسة محتوى الأمان (Content Security Policy)
        // ملاحظة: بما أن التطبيق API، الـ 'none' للـ default-src ممتازة جداً ومؤمنة
        $response->headers->set(
            'Content-Security-Policy',
            "default-src 'none'; " .
            "style-src 'self' 'unsafe-inline'; " .
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'; " .
            "img-src 'self' data:; " .
            "connect-src 'self'; " .
            "font-src 'self'; " .
            "frame-ancestors 'none'; " .
            "form-action 'self'; " .
            "base-uri 'self'; " .
            "object-src 'none'; " .
            "upgrade-insecure-requests"
        );



        // 7. صلاحيات المتصفح (Permissions-Policy)
        $response->headers->set(
            'Permissions-Policy',
            "geolocation=(), microphone=(), camera=(), fullscreen=(self), payment=()"
        );

        return $response;
    }
}
