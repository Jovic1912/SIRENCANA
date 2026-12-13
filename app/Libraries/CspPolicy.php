<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ContentSecurityPolicy;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Content Security Policy with style-src-attr support.
 *
 * CodeIgniter's CSP class has no config for the `style-src-attr` directive.
 * This app uses inline `style="..."` attributes in its views, so we append
 * `style-src-attr 'unsafe-inline'` to the final policy. Style elements keep
 * using nonces and scripts stay nonce-only, so the important protections
 * remain in place.
 */
class CspPolicy extends ContentSecurityPolicy
{
    public function finalize(ResponseInterface $response)
    {
        parent::finalize($response);

        $header = $response->getHeaderLine('Content-Security-Policy');

        if ($header !== '' && ! str_contains($header, 'style-src-attr')) {
            // setHeader() appends when the header already holds an array,
            // so remove it first to keep a single policy value.
            $response->removeHeader('Content-Security-Policy');
            $response->setHeader(
                'Content-Security-Policy',
                rtrim($header, '; ') . "; style-src-attr 'unsafe-inline'"
            );
        }
    }
}
