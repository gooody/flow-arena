<?php
use Illuminate\Support\Facades\Route;
//use Modules\Spa\Http\Controllers\SpaController;
use Illuminate\Http\Request;

require __DIR__.'/auth.php';

Route::group(['prefix' => 'api', ], function () {

/*
//    Route::group(['prefix' => 'profile', 'middleware' => []], function () {
//         //Route::get('/', [ProfileController::class, 'load'] )->name('api.profile.load');
//         
//         Route::get('/', function(){
//            sleep(1);
//            return [
//                'user' => [
//                    'name' => 'Nnamae',
//                    'lastName' => 'L name',
//                    'email' => 'email@email.com', 
//                    'theme' => 'dark',
//                ]
//            ];
//         } )->name('api.profile.load');
//         
//         Route::patch('/save', function() {
//            sleep(1);
//            return [
//                'saved' => true
//            ];
//         } )->name('api.profile.save');
//         
//
//
//
//         Route::group(['prefix' => 'settings', 'middleware' => []], function () {
//
//            Route::get('/load', function(){
//                sleep(1);
//                return [
//                    'settings' => [
//                        'automationsViewType' => 'table',
//                        'addOnsViewType' => 'cards',
//                        'theme' => 'darcula-dark',
//                    ]
//                ];
//            } )->name('api.profile.settings.load');
//
//
//
//            Route::patch('/update', function() {
//                sleep(1);
//                return [
//                    'saved' => true
//                ];
//            } )->name('api.profile.settings.update');
//        });
//
//    });
*/





//    Route::group(['prefix' => 'user', 'middleware' => []], function () {
//
//         Route::get('/list', function(){
//            sleep(1);
//            return [
//                'list' => [
//                    [ 'id' => 11, 'name' => 'Nnamae', 'lastName' => 'L name', 'email' => 'email@email.com',  ],
//                    [ 'id' => 12, 'name' => 'Nnamae', 'lastName' => 'L name', 'email' => 'email@email.com',  ],
//                    [ 'id' => 13, 'name' => 'Nnamae', 'lastName' => 'L name', 'email' => 'email@email.com',  ],
//                    [ 'id' => 14, 'name' => 'Nnamae', 'lastName' => 'L name', 'email' => 'email@email.com',  ],
//                ]
//            ];
//         } )->name('api.user.list');
//
//
//
//        Route::get('/load/{id}', function($id){
//            sleep(1);
//            return [
//                'user' => [
//                    'id' => $id,
//                    'name' => 'asdas!!!',
//                    'lastName' => 'dad!!!',
//                    'email' => 'sdfsd',
//                    'active' => true,
//                    'createdAt' => date('U'),
//                    'accessGroups' => ['1', '2'],
//                    'automations' => [
//                        [
//                            'id' => 1,
//                            'title' => 'Automation 0',
//                        ],
//                        [
//                            'id' => 2,
//                            'title' => 'Automation 1',
//                        ],
//                        [
//                            'id' => 3,
//                            'title' => 'Automation 2',
//                        ],
//                    ],
//                ]
//            ];
//        } )->name('api.user.load');
//
//        
//         Route::post('/save', function(){
//            sleep(1);
//            return [
//                'saved' => true
//            ];
//         } )->name('api.user.save');
//
//        Route::get('/access-groups', function(){
//            sleep(1);
//            return [
//                'groups' => [
//                    [ 'id' => 1, 'title' => 'groups Title 0!!!' ],
//                    [ 'id' => 2, 'title' => 'Title 1!!!' ],
//                    [ 'id' => 3, 'title' => 'Title 2!!!' ],
//                    [ 'id' => 4, 'title' => 'Title 3!!!' ],
//                    [ 'id' => 5, 'title' => 'Title 4!!!' ],
//                ]
//            ];
//        } )->name('api.user.access-groups');         
//
//
//
//
//
//
//
//
//        Route::group(['prefix' => 'group', 'middleware' => []], function () {
//            Route::get('/list', function(){
//                sleep(1);
//                return [
//                    'list' => [
//                        [ 'id' => 11, 'title' => 'title namae'  ],
//                        [ 'id' => 12, 'title' => 'title namae'  ],
//                        [ 'id' => 13, 'title' => 'title namae'  ],
//                        [ 'id' => 14, 'title' => 'title namae'  ],
//                    ]
//                ];
//            } )->name('api.user.group.list');
//
//
//            Route::get('/load/{id}', function($id){
//                sleep(1);
//                return [
//                    'group' => [
//                        'id' => $id,
//                        'title'=>'test name '.$id,
//                        'active'=>true,
//                        'allowedServers'=>['1', '3'],
//                        'permissions'=>['1', '3'],
//                        'availableAddOns'=>['1', '3'],
//                        'createdAt'=>date('U'),
//                    ]
//                ];
//            } )->name('api.user.group.load');
//
//            Route::post('/save', function(){
//                sleep(1);
//                return [
//                    'saved' => true
//                ];
//            } )->name('api.user.group.save');
//
//
//            Route::get('/available-add-ons', function(){
//                sleep(1);
//                return [
//                    'addOns' => [
//                        [ 'id' => 1, 'title' => 'addOns Title 0!!!' ],
//                        [ 'id' => 2, 'title' => 'Title 1!!!' ],
//                        [ 'id' => 3, 'title' => 'Title 2!!!' ],
//                        [ 'id' => 4, 'title' => 'Title 3!!!' ],
//                        [ 'id' => 5, 'title' => 'Title 4!!!' ],
//                    ]
//                ];
//            } )->name('api.user.group.available-add-ons');
//
//
//
//            Route::get('/available-servers', function(){
//                sleep(1);
//                return [
//                    'servers' => [
//                        [ 'id' => 1, 'title' => 'servers Title 0!!!' ],
//                        [ 'id' => 2, 'title' => 'Title 1!!!' ],
//                        [ 'id' => 3, 'title' => 'Title 2!!!' ],
//                        [ 'id' => 4, 'title' => 'Title 3!!!' ],
//                        [ 'id' => 5, 'title' => 'Title 4!!!' ],
//                    ]
//                ];
//            } )->name('api.user.group.available-servers');
//
//
//
//            Route::get('/admin-panel-permissions', function(){
//                sleep(1);
//                return [
//                    'permissions' => [
//                        [ 'id' => 1, 'title' => 'admin-panel-permissions Title 0!!!' ],
//                        [ 'id' => 2, 'title' => 'Title 1!!!' ],
//                        [ 'id' => 3, 'title' => 'Title 2!!!' ],
//                        [ 'id' => 4, 'title' => 'Title 3!!!' ],
//                        [ 'id' => 5, 'title' => 'Title 4!!!' ],
//                    ]
//                ];
//            } )->name('api.user.group.admin-panel-permissions');
//
//
//
//        });
//
//    });








//    Route::group(['prefix' => 'automation', 'middleware' => []], function () {
//
//
//        Route::post('/create', function(){
//            sleep(1);
//            return [
//                'automation' => [
//                    'id' => date('U'),
//                ]
//            ];
//        } )->name('api.automation.create');
//
//
//        Route::get('/list', function(){
//            sleep(1);
//            return [
//                'list' => [
//                    [ 'id' => 15, 'title' => 'title namae', 'status'=> 1, 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 10, 'title' => 'title namae', 'status'=> 0, 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 11, 'title' => 'title namae', 'status'=> 2, 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 12, 'title' => 'title namae', 'status'=> 1, 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 13, 'title' => 'title namae', 'status'=> 0, 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 14, 'title' => 'title namae', 'status'=> 1, 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                ]
//            ];
//        } )->name('api.automation.list');
//
//
//        Route::get('/addon-list', function(){
//            sleep(1);
//            return [
//                'addons' => [
//                    [ 'id' => 1215, 'title' => 'title namae', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 1210, 'title' => 'title namae', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 1211, 'title' => 'title namae', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 1212, 'title' => 'title namae', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 1213, 'title' => 'title namae', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 1214, 'title' => 'title namae', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                ]
//            ];
//        } )->name('api.automation.addon-list');
//
//
//        Route::get('/load/{id}', function($id){
//            sleep(1);
//            return [
//                'automation' => [
//                    'id' => $id,
//                    'title' => 'title title title title',
//                    'status' => 1,
//                    'image' => 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg',
//                    'addOns' => json_decode('[{"id":"1","type":"ApiReceiveTrigger","x":500,"y":50,"data":{"form":{"email":{"type":"input-email","label":"Email:","description":"Enter your Email to log in","labelClass":"mt-3","attr":{"placeholder":"Email"},"default":""},"name":{"type":"input-text","label":"Name:","labelClass":"mt-3","attr":{"placeholder":"Name"},"default":"","colAttr":{"cols":6}}},"values":{"email":"","name":""}}},{"id":"2","type":"ApiReceiveTrigger","x":500,"y":200,"data":{"form":{"email":{"type":"input-email","label":"Email:","description":"Enter your Email to log in","labelClass":"mt-3","attr":{"placeholder":"Email"},"default":""},"name":{"type":"input-text","label":"Name:","labelClass":"mt-3","attr":{"placeholder":"Name"},"default":"","colAttr":{"cols":6}}},"values":{"email":"","name":""}}},{"id":"3","type":"ApiReceiveTrigger","x":500,"y":350,"data":{"form":{"email":{"type":"input-email","label":"Email:","description":"Enter your Email to log in","labelClass":"mt-3","attr":{"placeholder":"Email"},"default":""},"name":{"type":"input-text","label":"Name:","labelClass":"mt-3","attr":{"placeholder":"Name"},"default":"","colAttr":{"cols":6}}},"values":{"email":"","name":""}}},{"id":"4","type":"ApiReceiveTrigger","x":500,"y":500,"data":{"form":{"email":{"type":"input-email","label":"Email:","description":"Enter your Email to log in","labelClass":"mt-3","attr":{"placeholder":"Email"},"default":""},"name":{"type":"input-text","label":"Name:","labelClass":"mt-3","attr":{"placeholder":"Name"},"default":"","colAttr":{"cols":6}}},"values":{"email":"","name":""}}}]', 1),
//                    'expansionPoints' => json_decode('[{"id":"111","from":"1","to":"2","aNode":{"id":"1","x":400,"y":100},"label":"label 0"},{"id":"112","from":"2","to":"3","key":"true","aNode":{"id":"2","x":400,"y":250},"label":"label 1"},{"id":"113","from":"2","to":"4","key":"false","aNode":{"id":"3","x":400,"y":400}},{"id":"114","from":"4","key":"false","aNode":{"id":"4","x":400,"y":550}}]', 1),
//                ]
//            ];
//        } )->name('api.automation.load');
//
//
//
//        Route::patch('/update/{id}', function() {
//            sleep(1);
//            return [
//                'updated' => true
//            ];
//        } )->name('api.automation.settings.update');
//
//
//        Route::post('/add/{automationId}/addon', function($automationId, Request $request){
//            sleep(1);
//
//            $id = date('U');
//            return [
//                'automation' => [
//                    'addOns' =>[
//                        [
//                            'id' => $id,
//                            'type' => "ApiReceiveTrigger",
//                            "x" => 0,
//                            "y" => 0,
//                            "data" =>json_decode('{"form":{"email":{"type":"input-email","label":"Email:","description":"Enter your Email to log in","labelClass":"mt-3","attr":{"placeholder":"Email"},"default":""},"name":{"type":"input-text","label":"Name:","labelClass":"mt-3","attr":{"placeholder":"Name"},"default":"","colAttr":{"cols":6}}},"values":{"email":"","name":""}}}', 1),
//                        ],
//                    ],
//                    'expansionPoints' =>[
//                        [
//                            "id" => $id+1,
//                            "from" => $request->from,
//                            "to" => $id,
//                            "aNode" => [
//                                "id" => $id+1,
//                                "x" => 0,
//                                "y" => 0
//                            ],
//                            "label" => "label 0"
//                        ],
//                        [
//                            "id" => $id+2,
//                            "from" => $id,
//                            "to" => $request->to,
//                            "aNode" => [
//                                "id" => $id+2,
//                                "x" => 0,
//                                "y" => 0
//                            ],
//                            "label" => "label 1"
//                        ],
//                    ]
//                ]
//            ];
//        } )->name('api.automation.add.addon');
//
//        Route::patch('/change/{id}/addon-position', function($id){
//            sleep(1);
//                return [
//                    'changed' => true
//                ];
//        } )->name('api.automation.change.addon-position');
//
//        Route::patch('/change/{id}/expansion-point-position', function($id){
//            sleep(1);
//                return [
//                    'changed' => true
//                ];
//        } )->name('api.automation.change.expansion-point-position');
//
//
//
//        Route::patch('/change/{id}/addon/{addonId}/form-field', function($id){
//            sleep(1);
//            return [
//                'changed' => true
//            ];
//        } )->name('api.automation.change.addon.form-field');
//
//        Route::delete('/delete/{id}/addon/{addonId}', function($id){
//            sleep(1);
//                return [
//                    'deleted' => true
//                ];
//        } )->name('api.automation.delete.addon');
//
//
//
//
//    });


//    Route::group(['prefix' => 'add-on', 'middleware' => []], function () {
//        Route::get('/list', function(){
//            sleep(1);
//            return [
//                'list' => [
//                    [ 'id' => 15, 'title' => 'title namae', 'enabled'=> true, 'description'=>'Some quick example text to build on the card title and make up the bulk of the card\'s content.', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 10, 'title' => 'title namae', 'enabled'=> true, 'description'=>'Some quick example text to build on the card title and make up the bulk of the card\'s content.', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 11, 'title' => 'title namae', 'enabled'=> true, 'description'=>'Some quick example text to build on the card title and make up the bulk of the card\'s content.', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 12, 'title' => 'title namae', 'enabled'=> true, 'description'=>'Some quick example text to build on the card title and make up the bulk of the card\'s content.', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 13, 'title' => 'title namae', 'enabled'=> true, 'description'=>'Some quick example text to build on the card title and make up the bulk of the card\'s content.', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                    [ 'id' => 14, 'title' => 'title namae', 'enabled'=> true, 'description'=>'Some quick example text to build on the card title and make up the bulk of the card\'s content.', 'image'=> 'https://mechdampiitb.github.io/assets/images/Course%20Reviews/Insti/cs663.jpeg' ],
//                ]
//            ];
//        } )->name('api.add-on.list');
//
//
//        Route::get('/load/{id}', function($id){
//            sleep(1);
//            return [
//                'addon' => [
//                    'id' => $id,
//                    'title' =>  "Image Optimizer",
//                    'status' =>  'enabled',          // enabled / disabled
//                    'image' =>  "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTnGWEwXpRS7z7rVaGrjIWWTdE8_TiYTGiYjA&s",
//                    'language' =>  'php',
//                    'description' =>  'This app optimizes images by compressing and converting them to modern formats. It can be used inside pipelines or as a standalone processor. This app optimizes images by compressing and converting them to modern formats. It can be used inside pipelines or as a standalone processor. This app optimizes images by compressing and converting them to modern formats. It can be used inside pipelines or as a standalone processor. This app optimizes images by compressing and converting them to modern formats. It can be used inside pipelines or as a standalone processor. ',
//                    'version' => '1.1.1.',
//                    'createdDate' => '22.11.2025',
//                    'lastUpdate' => '23.11.2025',
//                    'specifications' => [
//                        [
//                            'title' => "Input Data 0",
//                            'variables' => [
//                                [
//                                    'name'=> "Var name 0",
//                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
//                                    'type'=> "string",      // string number boolean any 
//                                ],
//                                [
//                                    'name'=> "Var name 0",
//                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
//                                    'type'=> "string",
//                                ],
//                                [
//                                    'name'=> "Var name 0",
//                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
//                                    'type'=> "string",
//                                ],
//                            ]                            
//                        ],
//                        [
//                            'title' => "Input Data 1",
//                            'variables' => [
//                                [
//                                    'name'=> "Var name 0",
//                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
//                                    'type'=> "string",      // string number boolean any 
//                                ],
//                                [
//                                    'name'=> "Var name 0",
//                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
//                                    'type'=> "string",
//                                ],
//                                [
//                                    'name'=> "Var name 0",
//                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
//                                    'type'=> "string",
//                                ],
//                            ]                            
//                        ],
//                    ]
//                ]
//            ];
//        } )->name('api.add-on.load');
//
//        Route::patch('/status-change/{id}', function($id){
//            sleep(1);
//            // Request !!!
//            return [
//                'updated' => true,
//            ];
//        } )->name('api.add-on.status-change');
//    });



//    Route::group(['prefix' => 'log', 'middleware' => []], function () {
//        Route::get('/list', function(){
//            sleep(1);
//            return [
//                'list' => [
//                    [ 'id' => 10, 'status'=>'success', 'date' => Date('U'), 'automation'=> 'automation name - 0', 'issue'=>'Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text' ],
//                    [ 'id' => 11, 'status'=>'warning', 'date' => Date('U'), 'automation'=> 'automation name - 0', 'issue'=>'Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text' ],
//                    [ 'id' => 12, 'status'=>'success', 'date' => Date('U'), 'automation'=> 'automation name - 0', 'issue'=>'Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text' ],
//                    [ 'id' => 13, 'status'=>'error', 'date' => Date('U'), 'automation'=> 'automation name - 0', 'issue'=>'Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text' ],
//                    [ 'id' => 14, 'status'=>'success', 'date' => Date('U'), 'automation'=> 'automation name - 0', 'issue'=>'Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text, Log text' ],
//                    
//                ]
//            ];
//        } )->name('api.log.list');
//
//    });




















});




//Route::get('/{any}', [SpaController::class, 'index'])->where('any', '.*');
