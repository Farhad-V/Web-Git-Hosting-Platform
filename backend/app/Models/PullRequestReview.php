<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PullRequestReview extends Model
{
    protected $fillable = ['pull_request_id', 'repository_branch_protection_id', 'reviewer_id', 'decision', 'head_commit', 'head_generation'];
}
