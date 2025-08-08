<?php

namespace App\Http\Controllers;

use App\Models\CarBrandsModel;

class BrandController extends BaseController
{
    public function getAllBrands(){

        try{
            $brands = CarBrandsModel::all();

            if($brands->isEmpty()){
                return $this->sendNoContent('No  brands available!');
            }

            return $this->sendResponse($brands,'success');
        }catch (\Exception $e) {
            return $this->sendServerError('Failed! Server Error '.$e->getMessage());
        }


    }

}
