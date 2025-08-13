<?php

namespace App\Models;

use CodeIgniter\Model;

class SystemSettingsModel extends Model
{
    protected $table = 'system_settings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'company_name', 'company_email', 'company_phone', 'company_address', 'theme', 'logo'
    ];
}
