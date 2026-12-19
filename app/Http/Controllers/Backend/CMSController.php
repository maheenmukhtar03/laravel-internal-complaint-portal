<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cms;
use Illuminate\Support\Arr;
use App\Helpers\Helper;
use App\Http\Requests\Backend\CmsRequest;
use App\Http\Requests\Frontend\UploadSliderImageFilesRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Session;
use App\Models\Slider;
use Illuminate\Support\Facades\File;

class CMSController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cmsPages = Cms::latest()->paginate(config('constants.per_page'));

        $data['cmsPages']  = $cmsPages;
        return view('backend.cms.index')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = array();
        $data['booleanOptions']     = config('constants.boolean_options');
        return view('backend.cms.create')->with($data);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function addImages()
    {
        $roleHaveAccess = true;
        $data['roleHaveAccess']         = $roleHaveAccess;
        $data['storeUrl']               = route('slider.files.store');
        $data['redirectUrl']            = route('add.slider.images');
        return view('backend.cms.addImages')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listImages()
    {
        $roleHaveAccess = true;
        $data['roleHaveAccess']         = $roleHaveAccess;
        $data['storeUrl']               = route('slider.images.list');
        $data['redirectUrl']            = route('slider.images.list');
        $data['Images'] = Slider::select("*")->orderBy('sort_order','ASC')->paginate(config('constants.images_per_page'));
        return view('backend.cms.imagesList')->with($data);
    }


    public function updateSliderImages(Request $request)
    {

        $id = $request->get('id');
        $sortOrder = $request->get('sortOrder');
        if($id){
            $slider = Slider::where(['id'=>$id])->first();
            $updated = $slider->update([
                'sort_order' => $sortOrder
            ]);

            if($updated){
                $jsonData['status'] = true;
                $jsonData['message'] = 'Images Uploaded successfully.';
            }

        }else{

            $jsonData['status'] = false;
            $jsonData['message'] = 'OOPs!! There is an error.';
        }
        return response()->json($jsonData);
    }


    public function deleteSliderImages(Request $request)
    {

        $id = $request->get('id');
        if($id){
            $slider = Slider::where(['id'=>$id])->first();
            $updated = $slider->delete();

            if($updated){
                $jsonData['status'] = true;
                $jsonData['message'] = 'Images Deleted successfully.';
            }

        }else{

            $jsonData['status'] = false;
            $jsonData['message'] = 'OOPs!! There is an error.';
        }
        return response()->json($jsonData);
    }


            /**
     * upload complaint Files
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function uploadSliderFiles(UploadSliderImageFilesRequest $request){

        try
		{
            $sliderFiles = array();
            $savedFilePath  = array();
            $allFilesData   = array();

            $validateValues = $request->validated();
            //return response()->json(['files' => 'ss','document' => 'documentName']);

            if (!empty($validateValues))
            {
                $loggedInId  =0;
                if(!empty(Auth::guard('complainant')->user()->id))
                {
                    $loggedInId                      = "c-".Auth::guard('complainant')->user()->id;
                }
                else
                {
                    $loggedInId                      = "u-".Auth::guard('web')->user()->id;
                }

                $files                              = Arr::get($validateValues,'attachment');
                $documentName                       = Arr::get($validateValues,'selected');


                $uploadFolderPath       = config('constants.files.temp'); //CHANGE
                $filetypesIconPath      = config('constants.files.filetypes');
                $fileExtensionForIcon   = config('constants.file_extension_for_icon');

                #get value from session
                if(\Session::get('sliderFiles'))
                    $sliderFiles = \Session::get('sliderFiles');

                    if(!empty($files))
                    {
                        $counter =count($sliderFiles)+1;
                        foreach ($files as $file)
                        {
                            $savedFilePath = array();
                            $filename = $file->getClientOriginalName(); // Get original filename
                            $fileExtension = strtolower($file->guessExtension()?$file->guessExtension():$file->getClientOriginalExtension());
                            $uniqueName = uniqid().'-'.time().'-'.$counter.'-'.$loggedInId;
                            $tempFilename = $uniqueName. '.' . $fileExtension; // Generate unique name
                            $file->storeAs('temp', $tempFilename); // Store in temp disk

                            //Store files name in array

                            $savedFilePath['id']          = $uniqueName;
                            $savedFilePath['name']        = $filename;
                            $savedFilePath['temp_name']   = $tempFilename;
                            $savedFilePath['file_path']   = asset($uploadFolderPath.$tempFilename);
                            if(in_array($fileExtension,$fileExtensionForIcon))
                            {
                                $savedFilePath['display_image_path'] = asset($filetypesIconPath).'/'.$fileExtension.'.png';

                            }else{

                                $savedFilePath['display_image_path'] = asset($filetypesIconPath).'/file.png';
                            }

                            $sliderFiles[$tempFilename] =array('file'=>$tempFilename,'original_file'=>$filename);

                            $allFilesData[] = $savedFilePath;

                            $counter++;

                        }

                        //Store files name in session
                        \Session::put('sliderFiles', $sliderFiles);
                    }

                    return response()->json($allFilesData);
            }else{
                return response()->json($allFilesData);
            }

        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);

        }
    }

    public function removeSliderFiles(Request $request)
    {
        $fileToRemove = $request->segment(2);

        if(!empty($fileToRemove))
        {
            $uploadFolderPath       = config('constants.files.temp');

            //unset from session
            if(!empty(\Session::get('sliderFiles')))
            {
                $sliderFiles = \Session::get('sliderFiles');
                # get file index

                if(array_key_exists($fileToRemove,$sliderFiles)){
                    // Unset the file name at the found index
                    unset($sliderFiles[$fileToRemove]);

                    // Update the session with the modified array
                    session(['sliderFiles' => $sliderFiles]);
                }
            }

            //Remove file
            $fileNameWithPath = "temp/".$fileToRemove;
            $this->removeTempFile($fileNameWithPath);

        }

        return true;
    }


    public function storeSliderImages(){
        $sliderFiles = \Session::get('sliderFiles');

        if (!empty($sliderFiles)) {
            $sliderDocumnet['document_name'] = 'sldierImages';

            foreach ($sliderFiles as $sliderFile) {
                $fileName = Arr::get($sliderFile, 'file');
                $sliderDocumnet['file'] = $fileName;
                $sliderDocumnet['original_file'] = Arr::get($sliderFile, 'original_file');

                $complaintDocument = Slider::create($sliderDocumnet);

                // Define the source file path (temporary file path)
                $sourceFile = 'temp' . DIRECTORY_SEPARATOR . $fileName;
                $sourceFilePath = Storage::disk('local')->path($sourceFile);

                // Destination path for uploaded file
                $destinationPath = public_path() . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'slider_images' . DIRECTORY_SEPARATOR . $fileName;

                // Move file from temporary location to destination path
                if (Storage::disk('local')->exists($sourceFile)) {
                    File::move($sourceFilePath, $destinationPath);
                }
            }

            $this->unsetcomplaintFilesSession();

            $jsonData['status'] = true;
            $jsonData['message'] = 'Images Uploaded successfully.';
        }else{
            $jsonData['status'] = false;
            $jsonData['message'] = 'OOPs!! There is an error.';
        }

        return response()->json($jsonData);
    }

    public function unsetcomplaintFilesSession()
    {
        \Session::forget('sliderFiles');
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CmsRequest $request)
    {
        Cms::create([
            'page'              => $request->page,
            'url'               => Helper::sluggify($request->page),
            'title'             => $request->title,
            'content'           => $request->content,
            'meta_keywords'     => $request->meta_keywords,
            'meta_description'  => $request->meta_description,
            'is_enabled'        => $request->is_enabled,
            'created_by'        => auth()->id(),
       ]);

        return redirect()->route('cms.index')
            ->withSuccess(__('CMS Page created successfully.'));
    }


     /**
     * Display the specified resource.
     *
     * @param  \App\Models\Cms  $cms
     * @return \Illuminate\Http\Response
     */
    public function show(Cms $cms)
    {
        $data['cmsPage']            = $cms;
        $data['booleanOptions']     = config('constants.boolean_options');
        return view('backend.cms.show')->with($data);
    }


     /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Cms  $cms
     * @return \Illuminate\Http\Response
     */
    public function edit(Cms $cms)
    {
        $data['cmsPage']            = $cms;
        $data['booleanOptions']     = config('constants.boolean_options');
        return view('backend.cms.edit')->with($data);
    }


     /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\CmsRequest  $request
     * @param  \App\Models\Cms  $cms
     * @return \Illuminate\Http\Response
     */
    public function update(CmsRequest $request, Cms $cms)
    {
        $cms->update(
            [
                'page'              => $request->page,
                'url'               => Helper::sluggify($request->page),
                'title'             => $request->title,
                'content'           => $request->content,
                'meta_keywords'     => $request->meta_keywords,
                'meta_description'  => $request->meta_description,
                'is_enabled'        => $request->is_enabled,
                'updated_by'        => auth()->id(),
           ]
        );

        return redirect()->route('cms.index')
            ->withSuccess(__('CMS Page updated successfully.'));
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Cms  $cms
     * @return \Illuminate\Http\Response
     */
    public function destroy(Cms $cms)
    {
        $cms->delete();

        return redirect()->route('cms.index')
            ->withSuccess(__('CMS Page deleted successfully.'));
    }

}
