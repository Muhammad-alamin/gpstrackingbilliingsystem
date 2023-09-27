<?php

namespace App\Http\Controllers\Admin;

use App\Feature;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class FeatureController extends Controller
{
    public function add_feature()
    {
        $feature  = Feature::latest()->get();
        return view('backend.feature.add_feature',compact('feature'));
    }

    public function feature_save(Request $request)
    {

        $features = new Feature();
        $features->name = $request->name;
        $features->description = $request->description;

        if ($request->hasFile('image')){

            $path = 'assets/backend/img/features';
            $img = $request->file('image');
            $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
            $img->move($path,$file_name);

            if ($features->image != null && file_exists($features->image)){
                unlink($features->image);
            }

            $features->image = $path .'/'. $file_name;

        }
        $features->save();

        Toastr::success('save Successfully :)','Success');
        return redirect()->back();

    }

    public function feature_delete($id)
    {
        $feature = Feature::find($id);

        if ($feature->image != null && file_exists($feature->image)){
            unlink($feature->image);
        }

        $feature = Feature::find($id)->delete();
        Toastr::success('Deleted Successfully :)','Success');
        return redirect()->back();
    }

    public function feature_edit($id)
    {
        $feature = Feature::find($id);
        return view('backend.feature.edit_feature',compact('feature'));
    }

    public function update_feature(Request $request,$id)
    {
        $features = Feature::find($id);

        if ($request->hasFile('image')){

            $path = 'assets/backend/img/features';
            $img = $request->file('image');
            $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
            $img->move($path,$file_name);

            if ($features->image != null && file_exists($features->image)){
                unlink($features->image);
            }

            $features->image = $path .'/'. $file_name;

        }

        $features->name = $request->name;
        $features->description = $request->description;

        $features->update();

        Toastr::success('Update Successfully!','Success');
        return redirect()->back();
    }


}
