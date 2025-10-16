<?php

namespace App\Http\Controllers\Admin\Agent;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AgentController extends Controller
{
    public function agents(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $agents = User::where('type', 'Agent')->get();
        return view('admin.agents.list', compact('agents'));
    }

    public function agentsDetail($agentId): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $agentDetail = User::where('id', Crypt::decrypt($agentId))->first();
        return view('admin.agents.detail', compact('agentDetail'));
    }

    public function agentsEdit($agentId): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $agentDetail = User::where('id', Crypt::decrypt($agentId))->first();
        return view('admin.agents.edit', compact('agentDetail'));
    }

    public function agentsProfileImageUpdate(Request $request, $agentId): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'image' => 'The image must be a jpeg, png, jpg, gif, or svg file and not exceed 2 MB.',
        ]);

        try {
            DB::beginTransaction();

            $profile_image = null;
            if ($image = $request->file('image')) {
                $profile_image = FileUpload::FileUpload($image, "profile-images", auth()->user()->profile ?? null);
            }

            $agent_update = UserDetail::where('user_id', Crypt::decrypt($agentId))->first();
            $agent_update->profile = $profile_image;
            $agent_update->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Agent profile image updated successfully.');
            $response['show_val'] = $agent_update->userInfo?->getUserPic() ?? '';

            Log::info('Successfully update the agent profile image', ['upload' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the agent profile image. Please try again later.');
            Log::info('The system is unable to update the agent profile image. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function agentsUpdate(Request $request, $agentId): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'agent_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . Crypt::decrypt($agentId)],
        ]);
        try {
            DB::beginTransaction();
            $userDetail = UserDetail::where('user_id', Crypt::decrypt($agentId) ?? null)->first();

            //---User Login Info---\\
            $userInfo = $userDetail->userInfo;
            $userInfo->first_name = $request->agent_name ?? null;
            $userInfo->last_name = null;
            $userInfo->email = $request->email ?? null;
            $userInfo->save();

            //---User Detail---\\
            $userDetail->phone_number = $request->phone_number ?? null;
            $userDetail->save();
            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Agent profile information updated successfully.');
            Log::info('Agent profile information updated successfully.', ['update' => 'success' ?? '']);

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the agent profile information. Please try again later.');
            Log::info('The system is unable to update the agent profile information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function agentsUpdateStatus(Request $request, $agentId): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $userStatus = User::find(Crypt::decrypt($agentId) ?? null);
            $userStatus->status = $userStatus->status == 'Active' ? 'In-active' : 'Active';
            $userStatus->save();

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Agent status updated successfully.');
            $response['redirect_url'] = route('admin.agents.detail', $agentId);
            Log::info('Agent status updated successfully.', ['update' => 'success' ?? '']);

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the agent status. Please try again later.');
            Log::info('The system is unable to update the agent status. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function agentsDelete($id): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $agents_id = Crypt::decrypt($id);
            User::where('id', $agents_id)->delete();
            UserDetail::where('user_id', $agents_id)->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Agent information removed successfully.');
            Log::info('Successfully removed the agent info', ['removed' => 'success' ?? '']);

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the agent information. Please try again later.');
            Log::info('The system is unable to remove the agent information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
}
