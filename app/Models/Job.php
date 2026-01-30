<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job
{
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Director',
                'salary' => 'R50 000'
             ],

             [
                'id' => 2,
                'title' => 'programmer',
                'salary' => 'R100 000'
            ],

            [
            'id' => 3,
            'title' => 'teacher',
            'salary' => 'R20 000'
            ],
        ];
    }
}
