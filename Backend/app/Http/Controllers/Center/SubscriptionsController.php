<?php

namespace App\Http\Controllers\Center;

use Symfony\Component\HttpFoundation\Response;

class SubscriptionsController extends CenterController
{
    public function __invoke(): Response
    {
        return response()->view('center.subscriptions', ['center' => $this->center()]);
    }
}
