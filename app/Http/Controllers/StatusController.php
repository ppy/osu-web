<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Response;

class StatusController extends Controller
{
    public function show(): Response
    {
        try {
            User::none()->first();
            \Cache::connection()->ping();
            \LaravelRedis::connection($GLOBALS['cfg']['session']['connection'])->ping();
        } catch (\Throwable) {
            // the catch should probably be more specific but eh ┐(･_･)┌
            return response(['status' => 'server problem'], 503);
        }

        return response(['status' => 'ok']);
    }
}
