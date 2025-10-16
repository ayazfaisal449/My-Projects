<?php

namespace App\Http\Controllers\Admin\Services;

use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\ServiceAgenda;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ServicesAgendaController extends Controller
{
    public function index()
    {
        $services_agenda =  ServiceAgenda::where('added_by', auth()->user()->id)->get();
        return view('admin.services.agenda', compact('services_agenda'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:250',
        ]);

        try {
            DB::beginTransaction();

            $addServiceAgenda = ServiceAgenda::create([
                'name' => $request->name,
                'added_by' => auth()->user()->id,
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Service agenda added successfully.');
            $response['redirect_url'] = route('admin.services.agenda.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the service agenda information. Please try again later.');
            Log::info('The system is unable to add the service agenda information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:250',
        ]);
        try {
            $serviceAgenda_id = Crypt::decrypt($id);
            $serviceAgenda = ServiceAgenda::findOrFail($serviceAgenda_id);

            DB::beginTransaction();

            $serviceAgenda->name = $request->name;
            $serviceAgenda->save();

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Service agenda updated successfully.');
            $response['redirect_url'] = route('admin.services.agenda.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the service agenda information. Please try again later.');
            Log::info('The system is unable to update the service agenda information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $serviceAgenda_id = Crypt::decrypt($id);
            $serviceAgenda = ServiceAgenda::findOrFail($serviceAgenda_id);
            $serviceAgenda->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Service agenda removed successfully.');

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the service agenda. Please try again later.');
            Log::info('The system is unable to remove the service agenda. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
}
