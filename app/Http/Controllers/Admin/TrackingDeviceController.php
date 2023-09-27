<?php

namespace App\Http\Controllers\Admin;

use App\TrackingDevice;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class TrackingDeviceController extends Controller
{
    public function tracking_device()
    {
        $device = TrackingDevice::latest()->get();
        return view('backend.tracking_device',compact('device'));
    }


    public function tracking_device_save(Request $request)
    {

        $device = new TrackingDevice();
        $device->device_name = $request->name;
        $device->description = $request->description;

        if ($request->hasFile('image')){

            $path = 'assets/backend/img/trackingDevices';
            $img = $request->file('image');
            $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
            $img->move($path,$file_name);

            if ($device->image != null && file_exists($device->image)){
                unlink($device->image);
            }

            $device->image = $path .'/'. $file_name;

        }
        $device->save();
        Toastr::success('save Successfully :)','Success');
        return redirect()->back();



    }



    public function tracking_device_delete($id)
    {
        $device = TrackingDevice::find($id);

        if ($device->image != null && file_exists($device->image)){
            unlink($device->image);
        }

        $device->delete();
        Toastr::success('Successfully Deleted :)','Success');
        return redirect()->back();
    }


}
