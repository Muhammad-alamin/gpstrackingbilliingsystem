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
        $price = Feature::find($id);
        $image = $request->file('image');
        if(isset($image))
        {
//            make unipue name for image
            $currentDate = Carbon::now()->toDateString();
            $imageName  = $currentDate.'-'.uniqid().'.'.$image->getClientOriginalExtension();

            if(!Storage::disk('public')->exists('feature'))
            {
                Storage::disk('public')->makeDirectory('feature');
            }
//            delete old post image
            if(Storage::disk('public')->exists('feature/'.$price->image))
            {
                Storage::disk('public')->delete('feature/'.$price->image);
            }
            $moveImage = Image::make($image)->resize(70,70)->stream();
            Storage::disk('public')->put('feature/'.$imageName,$moveImage);

        } else {
            $imageName = $price->image;
        }

        $price->image = $imageName;
        $price->name = $request->name;
        $price->update();

        Toastr::success('Update Successfully!','Success');
        return redirect()->back();
    }


}
