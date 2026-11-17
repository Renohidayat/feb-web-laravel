<?php

namespace App\Csp;

use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;

class AppPolicy implements Preset
{
    public function configure(Policy $policy): void
    {
        $policy
            ->add(Directive::DEFAULT, Keyword::SELF)
            ->add(Directive::IMG, [Keyword::SELF, 'data:', 'https:'])
            ->add(Directive::FONT, [
                Keyword::SELF,
                'https://fonts.gstatic.com',
                'data:',
            ])
            ->add(Directive::STYLE, [
                Keyword::SELF,
                Keyword::UNSAFE_INLINE,
                'https://cdn.jsdelivr.net',
                'https://cdnjs.cloudflare.com',
                'https://fonts.googleapis.com',
            ])
            ->add(Directive::SCRIPT, [
                Keyword::SELF,
                Keyword::UNSAFE_INLINE,
                Keyword::UNSAFE_EVAL,
                'https://cdn.jsdelivr.net',
                'https://cdnjs.cloudflare.com',
            ])
            ->add(Directive::CONNECT, [
                Keyword::SELF,
                'https://cdn.jsdelivr.net',
                'https://fast.wistia.com',
                'https://cdn.ckeditor.com',
            ])
            ->add(Directive::FORM_ACTION, Keyword::SELF)
            ->add(Directive::FRAME_ANCESTORS, Keyword::SELF)
            ->add(Directive::BASE, Keyword::SELF)
            // ✅ Tambahan: izinkan Google Maps & YouTube di iframe
            ->add(Directive::FRAME, [
                Keyword::SELF,
                'https://www.google.com',
                'https://maps.google.com',
                'https://www.youtube.com',
                'https://fast.wistia.com',
                'https://fast.wistia.net',
                'https://cdn.ckeditor.com',
            ]);
    }
}