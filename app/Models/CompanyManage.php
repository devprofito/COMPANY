<?php

namespace App\Models;
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;


use Illuminate\Database\Eloquent\Model;

class CompanyManage extends Model
{
    // use SoftDeletes;



    use HasFactory;
    protected $table = 'Company_manage';
 

    protected $fillable = ['companyname', 'user_id', 'address', 'industry','status'];
}
