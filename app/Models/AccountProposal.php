<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\SoftDeletes;

class AccountProposal extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'account_proposals';

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'npp',
        'role',
        'office_code',
        'office_name',
        'employee_card_file',
        'reason',
        'status',
        'proposer',
        'kepala_cabang_approval',
        'super_admin_approval',
        'rejection_reason',
    ];

    protected $dates = ['deleted_at'];

    const STATUS_PENDING_KEPALA = 'SUBMITED';
    const STATUS_PENDING_SUPER_ADMIN = 'APPROVED';
    const STATUS_CREATED = 'CREATED';
    const STATUS_REJECTED = 'REJECTED';
}
