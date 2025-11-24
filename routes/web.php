<?php

use App\Models\Bike;
use App\Models\Company;
use Faker\Provider\Company as ProviderCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/about', function () {
    return "This is the about us page.";
});



Route::get('/aboutuss', function () {
    return view ("aboutus");
});

route::get('/hello',function () {
    return view ("welcome");
});

route::get('/laptop',function () {
    return view ("drona");
});


route::get('/vanilla',function () {
    return view ("icecream");
});

route::get('/',function () {
    $companies = Company::all();
    // return $companies;
    return view ('home', compact('companies'));
});

route::post('/save-company',function (Request $request) {
    //  return $request->all();
    $company = new company ();
    $company->name = $request->name;
    $company->Email = $request->email;
    $company->Phone = $request->phone;
    $company->Address = $request->address;
    $company->save();
    return redirect()->back();
});

route::post('/save-bike',function (Request $request) {
    // return $request->all();
    $bike = new Bike();
    $bike->name = $request->name;
    $bike->cc = $request->cc;
    $bike->model = $request->model;
    $bike->price = $request->price;
    $bike->save();
    return redirect()->back();
});

Route::delete('/delete-company/{id}',function ($id) {
    // return "$id";
    // return company::find($id);
    // return $id;
company::find($id)->delete();
return redirect("/");
});

