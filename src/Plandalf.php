<?php

namespace Plandalf\Statamic;

use Statamic\Tags\Tags;

class Plandalf extends Tags
{
    public function checkout(): string
    {
        return app(Elements::class)->render('checkout', $this->params->all());
    }

    public function embed(): string
    {
        return app(Elements::class)->render('embed', $this->params->all());
    }

    public function timer(): string
    {
        return app(Elements::class)->render('timer', $this->params->all());
    }
}
