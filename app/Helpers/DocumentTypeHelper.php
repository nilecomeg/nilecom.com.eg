<?php

namespace App\Helpers;

use App\DocumentType;
use App\Document;
use App\Helpers\Request as RequestHelper;

class DocumentTypeHelper{
	
	public static function addDocumentType($request)
	{
        $document = DocumentType::create(RequestHelper::mergeTransAttrs($request));
        $file = $request->file('icon');
        $path = public_path('images/documents');
        if($file != null){
            $image = Uploader::upload($file,$path);
            DocumentType::where('id',$document->id)->update([
                'icon' => $image,
            ]);
        }
        if($document){
            return ['data' => $document];
        }       
	}

    public static function editDocumentType($request,$id)
	{		
		if($document = DocumentType::find($id)) {
            $document->update(RequestHelper::mergeTransAttrs($request));
            $file = $request->file('icon');
            $path = public_path('images/documents');
            if($request->hasFile('icon')){
                $image = Uploader::upload($file,$path);
                DocumentType::where('id',$document->id)->update([
                    'icon' => $image,
                ]);
            }
            if($document){
                return ['data' => $document];
            }       
		}
	}
}