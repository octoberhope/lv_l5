<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PostController;

//create product
Route::post("/products",[PostController::class,"createProduct"]);

//get products
Route::get("/products",[PostController::class,"getProducts"]);

//get product by id
Route::get("/products/id/{product_id}",[PostController::class,"getProductById"]);

//delete product by id
Route::delete("/products/id/{product_id}",[PostController::class,"deleteProduct"]);

//update product
Route::put("/products",[PostController::class,"updateProduct"]);




//get(get data from server)
//post(send data to server (create new))
//put(server data update)
//delete(delete data from server)

//stataus(code) 100(info code) 200(success) 300(redirect (server change))
//  400(client request error) 500(server error(backend error))