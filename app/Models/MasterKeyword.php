<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterKeyword extends Model
{
    protected $fillable = ['user_id', 'keywords'];

        public static function getUsersProfile(Request $r)
        {
            $title = $r->input('query')
                ?? $r->input('search')
                ?? $r->input('keywords')
                ?? $r->input('title');

            $query = MasterUserDetail::query()
                ->leftJoin('business_infos', 'master_user_details.user_id', '=', 'business_infos.user_id')
                ->leftJoin('master_industries', 'master_industries.id', '=', 'business_infos.industry_id')
                ->select(
                    'master_user_details.*',
                    'business_infos.legal_name as business_name', 
                    'business_infos.industry_id',
                    'master_industries.title as industry_name'
                );

            if (!empty(trim($title ?? ''))) {
                $user_ids = MasterKeyword::where('keywords', 'LIKE', "%$title%")
                    ->pluck('user_id');

                if ($user_ids->isNotEmpty()) {
                    $query->whereIn('master_user_details.user_id', $user_ids);
                } else {
                    $query->where(function ($q) use ($title) {
                        $q->where('master_user_details.fname', 'LIKE', "%$title%")
                            ->orWhere('master_user_details.dept', 'LIKE', "%$title%")
                            ->orWhere('master_user_details.desg', 'LIKE', "%$title%");
                    });
                }
            }

            return $query->orderBy('master_user_details.emp_id', 'DESC')->get();
        }
}
