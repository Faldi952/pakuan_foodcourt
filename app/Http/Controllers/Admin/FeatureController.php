<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AppFeature;

class FeatureController extends Controller
{
    public function index()
    {
        $features = AppFeature::all();
        return view('admin.features.index', compact('features'));
    }

    public function toggle(Request $request, AppFeature $feature)
    {
        $feature->update([
            'is_active' => !$feature->is_active
        ]);

        return response()->json([
            'success' => true,
            'is_active' => $feature->is_active,
            'message' => 'Status fitur berhasil diperbarui.'
        ]);
    }

    public function toggleRole(Request $request)
    {
        $featureId = $request->feature_id;
        $role = $request->role;

        $exists = \App\Models\AppFeatureRole::where('app_feature_id', $featureId)
            ->where('role', $role)
            ->first();

        if ($exists) {
            $exists->delete();
            $active = false;
        } else {
            \App\Models\AppFeatureRole::create([
                'app_feature_id' => $featureId,
                'role' => $role
            ]);
            $active = true;
        }

        return response()->json([
            'success' => true,
            'is_active' => $active
        ]);
    }

    public function toggleUser(Request $request)
    {
        $featureId = $request->feature_id;
        $userId = $request->user_id;

        $user = \App\Models\User::findOrFail($userId);
        
        $exists = \DB::table('app_feature_user')
            ->where('app_feature_id', $featureId)
            ->where('user_id', $userId)
            ->exists();

        if ($exists) {
            \DB::table('app_feature_user')
                ->where('app_feature_id', $featureId)
                ->where('user_id', $userId)
                ->delete();
            $active = false;
        } else {
            \DB::table('app_feature_user')->insert([
                'app_feature_id' => $featureId,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $active = true;
        }

        return response()->json([
            'success' => true,
            'is_active' => $active
        ]);
    }
}
