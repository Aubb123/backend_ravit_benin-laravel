<?php

use App\Http\Controllers\AccountDeletionRequestController;
use App\Http\Controllers\BecomeFinancierController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DeliverieController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FreeDeliveryDayController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\MerchantApplicationController;
use App\Http\Controllers\OrderCanceledController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDeliverieController;
use App\Http\Controllers\PackController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SubscribeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

Route::middleware('verifiedUserEmailIsConfirm', 'verifyUserAccount', 'checkExpiredOrders', 'emailAlertMiddleware')->group(function () {
    // Route frontend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Route frontend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Route frontend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Route frontend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Route frontend ///////////////////////////////
    Route::controller(MainController::class)->group(function () {
        Route::get('/', 'frontend_index')->name('frontend.index');
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        // Route download app mobile ios
        Route::get('/download/ios', 'download_ios')->name('download.ios');
    });

    Route::controller(AccountDeletionRequestController::class)->group(function () {
        Route::get('/delete/account', 'frontend_delete_account_index')->name('frontend.delete_account.index');
        Route::post('/store', 'frontend_delete_account_store')->name('frontend.delete_account.store');
        Route::get('/deletion/verify', 'frontend_account_deletion_verify')->name('frontend.account.deletion.verify');
        Route::post('/deletion/verify', 'frontend_account_deletion_verify_post')->name('frontend.account.deletion.verify.post');
    });




    // Route backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Route backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Route backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Route backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Route backend ///////////////////////////////
    Route::middleware('auth', 'checkUserRole:1,2,6')->group(function () {

        // Start Route mains 
        Route::controller(MainController::class)->group(function () {
            Route::get('/dashboard/index', 'backend_index')->name('backend.index');
            Route::get('/dashboard/profile/show', 'backend_profile_show')->name('backend.profile.show');
            Route::get('/dashboard/profile/edit', 'backend_profile_edit')->name('backend.profile.edit');
            Route::put('/dashboard/profile/update/{token}', 'backend_profile_update')->name('backend.profile.update');
        });
        // End Route mains 

        // Start Route roles 
        Route::prefix('/dashboard/roles')->group(function () {
            Route::controller(RoleController::class)->group(function () {
                Route::get('/index', 'backend_roles_index')->name('backend.roles.index');
                Route::get('/show/{token}', 'backend_roles_show')->name('backend.roles.show');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::get('/edit/{token}', 'backend_roles_edit')->name('backend.roles.edit');
                    Route::put('/update/{token}', 'backend_roles_update')->name('backend.roles.update');
                });
                // ...
                Route::get('/users/{token}', 'backend_roles_users')->name('backend.roles.users');
                // ...
            });
        });
        // End Route roles 

        // Start Route des users 
        Route::prefix('/dashboard/users')->group(function () {
            Route::controller(UserController::class)->group(function () {
                Route::get('/index', 'backend_users_index')->name('backend.users.index');
                Route::get('/create', 'backend_users_create')->name('backend.users.create');
                Route::post('/store', 'backend_users_store')->name('backend.users.store');
                Route::get('/show/{token}', 'backend_users_show')->name('backend.users.show');
                Route::get('/edit/{token}', 'backend_users_edit')->name('backend.users.edit');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::put('/update/{token}', 'backend_users_update')->name('backend.users.update');
                    Route::delete('/destroy/{token}', 'backend_users_destroy')->name('backend.users.destroy');
                });        
                // ...
                Route::get('/faqs/{token}', 'backend_users_faqs')->name('backend.users.faqs');
                Route::get('/blogs/{token}', 'backend_users_blogs')->name('backend.users.blogs');
                Route::get('/comments/{token}', 'backend_users_comments')->name('backend.users.comments');
                Route::get('/replies/{token}', 'backend_users_replies')->name('backend.users.replies');
                Route::get('/orders/{token}', 'backend_users_orders')->name('backend.users.orders');

                // ...

                Route::get('/add-points/{token}', 'backend_users_add_points')->name('backend.users.add-points');
                Route::post('/add-points/{token}', 'backend_users_add_points_store')->name('backend.users.add-points.store');

            });
        }); 
        // End Route des users 

        // Start Route des free_delivery_days 
        Route::prefix('/dashboard/free_delivery_days')->group(function () {
            Route::controller(FreeDeliveryDayController::class)->group(function () {
                Route::get('/index', 'backend_free_delivery_days_index')->name('backend.free_delivery_days.index');
            });
        }); 
        // End Route des free_delivery_days

        // Start Route des faqs 
        Route::prefix('/dashboard/faqs')->group(function () {
            Route::controller(FaqController::class)->group(function () {
                Route::get('/index', 'backend_faqs_index')->name('backend.faqs.index');
                Route::get('/create', 'backend_faqs_create')->name('backend.faqs.create');
                Route::post('/store', 'backend_faqs_store')->name('backend.faqs.store');
                Route::get('/show/{token}', 'backend_faqs_show')->name('backend.faqs.show');
                Route::get('/edit/{token}', 'backend_faqs_edit')->name('backend.faqs.edit');
                Route::put('/update/{token}', 'backend_faqs_update')->name('backend.faqs.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_faqs_destroy')->name('backend.faqs.destroy');
                });  
            });
        }); 
        // End Route des faqs

        // Start Route des categories 
        Route::prefix('/dashboard/categories')->group(function () {
            Route::controller(CategoryController::class)->group(function () {
                Route::get('/index', 'backend_categories_index')->name('backend.categories.index');
                Route::get('/create', 'backend_categories_create')->name('backend.categories.create');
                Route::post('/store', 'backend_categories_store')->name('backend.categories.store');
                Route::get('/show/{token}', 'backend_categories_show')->name('backend.categories.show');
                Route::get('/edit/{token}', 'backend_categories_edit')->name('backend.categories.edit');
                Route::put('/update/{token}', 'backend_categories_update')->name('backend.categories.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_categories_destroy')->name('backend.categories.destroy');
                });        
                // ...
                Route::get('/blogs/{token}', 'backend_categories_blogs')->name('backend.categories.blogs');
                Route::get('/products/{token}', 'backend_categories_products')->name('backend.categories.products');
                // ...
            });
        }); 
        // End Route des categories 

        // Start Route des tags 
        Route::prefix('/dashboard/tags')->group(function () {
            Route::controller(TagController::class)->group(function () {
                Route::get('/index', 'backend_tags_index')->name('backend.tags.index');
                Route::get('/create', 'backend_tags_create')->name('backend.tags.create');
                Route::post('/store', 'backend_tags_store')->name('backend.tags.store');
                Route::get('/show/{token}', 'backend_tags_show')->name('backend.tags.show');
                Route::get('/edit/{token}', 'backend_tags_edit')->name('backend.tags.edit');
                Route::put('/update/{token}', 'backend_tags_update')->name('backend.tags.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_tags_destroy')->name('backend.tags.destroy');
                });        
                // ...
                Route::get('/blogs/{token}', 'backend_tags_blogs')->name('backend.tags.blogs');
                // ...
            });
        }); 
        // End Route tags 

        // Start Route des blogs 
        Route::prefix('/dashboard/blogs')->group(function () {
            Route::controller(BlogController::class)->group(function () {
                Route::get('/index', 'backend_blogs_index')->name('backend.blogs.index');
                Route::get('/create', 'backend_blogs_create')->name('backend.blogs.create');
                Route::post('/store', 'backend_blogs_store')->name('backend.blogs.store');
                Route::get('/show/{token}', 'backend_blogs_show')->name('backend.blogs.show');
                Route::get('/edit/{token}', 'backend_blogs_edit')->name('backend.blogs.edit');
                Route::put('/update/{token}', 'backend_blogs_update')->name('backend.blogs.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_blogs_destroy')->name('backend.blogs.destroy');
                });  
                // ...
                Route::get('/comments/{token}', 'backend_blogs_comments')->name('backend.blogs.comments');
                Route::get('/replies/{token}', 'backend_blogs_replies')->name('backend.blogs.replies');
                // ...
            });
        }); 
        // End Route des blogs
                
        // Start Route des comments 
        Route::prefix('/dashboard/comments')->group(function () {
            Route::controller(CommentController::class)->group(function () {
                Route::get('/index', 'backend_comments_index')->name('backend.comments.index');
                Route::get('/show/{token}', 'backend_comments_show')->name('backend.comments.show');
                Route::put('/update/{token}', 'backend_comments_update')->name('backend.comments.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_comments_destroy')->name('backend.comments.destroy');
                });        
                // ...
                Route::get('/replies/{token}', 'backend_comments_replies')->name('backend.comments.replies');
                // ...
            });
        }); 
        // End Route des comments

        // Start Route des replies 
        Route::prefix('/dashboard/replies')->group(function () {
            Route::controller(ReplyController::class)->group(function () {
                Route::get('/index', 'backend_replies_index')->name('backend.replies.index');
                Route::get('/show/{token}', 'backend_replies_show')->name('backend.replies.show');
                Route::put('/update/{token}', 'backend_replies_update')->name('backend.replies.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_replies_destroy')->name('backend.replies.destroy');
                });        
            });
        }); 
        // End Route des replies  

        // Start Route des subscribes 
        Route::prefix('/dashboard/subscribes')->group(function () {
            Route::controller(SubscribeController::class)->group(function () {
                Route::get('/index', 'backend_subscribes_index')->name('backend.subscribes.index');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::get('/edit/{token}', 'backend_subscribes_edit')->name('backend.subscribes.edit');
                    Route::put('/update/{token}', 'backend_subscribes_update')->name('backend.subscribes.update');
                    Route::delete('/destroy/{token}', 'backend_subscribes_destroy')->name('backend.subscribes.destroy');
                });        
            });
        }); 
        // End Route des subscribes

        // Start Route logs 
        Route::prefix('/dashboard/logs')->group(function () {
            Route::controller(LogController::class)->group(function () {
                Route::get('/index', 'backend_logs_index')->name('backend.logs.index');
                Route::get('/show/{token}', 'backend_logs_show')->name('backend.logs.show');
            });
        });
        // End Route logs 

        // Start Route des contacts 
        Route::prefix('/dashboard/contacts')->group(function () {
            Route::controller(ContactController::class)->group(function () {
                Route::get('/index', 'backend_contacts_index')->name('backend.contacts.index');
                Route::get('/show/{token}', 'backend_contacts_show')->name('backend.contacts.show');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_contacts_destroy')->name('backend.contacts.destroy');
                });        
            });
        }); 
        // End Route des contacts

        // Start Routes suppliers 
        Route::prefix('/dashboard/suppliers')->group(function () {
            Route::controller(SupplierController::class)->group(function () {
                Route::get('/index', 'backend_suppliers_index')->name('backend.suppliers.index');
                Route::get('/create', 'backend_suppliers_create')->name('backend.suppliers.create');
                Route::post('/store', 'backend_suppliers_store')->name('backend.suppliers.store');
                Route::get('/show/{token}', 'backend_suppliers_show')->name('backend.suppliers.show');
                Route::get('/edit/{token}', 'backend_suppliers_edit')->name('backend.suppliers.edit');
                Route::put('/update/{token}', 'backend_suppliers_update')->name('backend.suppliers.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_suppliers_destroy')->name('backend.suppliers.destroy');
                });    
                // ...
                Route::get('/products/{token}', 'backend_suppliers_products')->name('backend.suppliers.products');
                // ...
            });
        }); 
        // End Route suppliers

        // Start Route des products 
        Route::prefix('/dashboard/products')->group(function () {
            Route::controller(ProductController::class)->group(function () {
                Route::get('/index', 'backend_products_index')->name('backend.products.index');
                Route::get('/create', 'backend_products_create')->name('backend.products.create');
                Route::post('/store', 'backend_products_store')->name('backend.products.store');
                Route::get('/show/{token}', 'backend_products_show')->name('backend.products.show');
                Route::get('/edit/{token}', 'backend_products_edit')->name('backend.products.edit');
                Route::put('/update/{token}', 'backend_products_update')->name('backend.products.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_products_destroy')->name('backend.products.destroy');
                });        
                // ...
                Route::get('/packs/{token}', 'backend_products_packs')->name('backend.products.packs');
                // ...
            });
        }); 
        // End Route products 

        // Start Route des packs 
        Route::prefix('/dashboard/packs')->group(function () {
            Route::controller(PackController::class)->group(function () {
                Route::get('/index', 'backend_packs_index')->name('backend.packs.index');
                Route::get('/create', 'backend_packs_create')->name('backend.packs.create');
                Route::post('/store', 'backend_packs_store')->name('backend.packs.store');
                Route::get('/show/{token}', 'backend_packs_show')->name('backend.packs.show');
                Route::get('/edit/{token}', 'backend_packs_edit')->name('backend.packs.edit');
                Route::put('/update/{token}', 'backend_packs_update')->name('backend.packs.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_packs_destroy')->name('backend.packs.destroy');
                });   
                // ...
                Route::get('/products/{token}', 'backend_packs_products')->name('backend.packs.products');
                // ...     
            });
        }); 
        // End Route packs 
        
        // Start Route des methodes de paiement 
        Route::prefix('/dashboard/payment_methods')->group(function () {
            Route::controller(PaymentMethodController::class)->group(function () {
                Route::get('/index', 'backend_payment_methods_index')->name('backend.payment_methods.index');
                Route::get('/show/{token}', 'backend_payment_methods_show')->name('backend.payment_methods.show');
                Route::get('/edit/{token}', 'backend_payment_methods_edit')->name('backend.payment_methods.edit');
                Route::put('/update/{token}', 'backend_payment_methods_update')->name('backend.payment_methods.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_payment_methods_destroy')->name('backend.payment_methods.destroy');
                });   
                // ...
                Route::get('/transactions/{token}', 'backend_payment_methods_transactions')->name('backend.payment_methods.transactions');
                // ...     
            });
        }); 
        // End Route des methodes de paiement 

        // Start Route des commandes 
        Route::prefix('/dashboard/orders')->group(function () {
            Route::controller(OrderController::class)->group(function () {
                Route::get('/index', 'backend_orders_index')->name('backend.orders.index');
                Route::get('/show/{token}', 'backend_orders_show')->name('backend.orders.show');
                // ...
                Route::get('/transactions/{token}', 'backend_orders_transactions')->name('backend.orders.transactions');
                Route::get('/orderDeliveries/{token}', 'backend_orders_orderDeliveries')->name('backend.orders.orderDeliveries');
                Route::get('/orderCanceleds/{token}', 'backend_orders_orderCanceleds')->name('backend.orders.orderCanceleds');
                Route::get('/incomes/{token}', 'backend_orders_incomes')->name('backend.orders.incomes');
                // ... 
            });
        }); 
        // End Route des commandes

        // Start Route des commandes annullées
        Route::prefix('/dashboard/orderCanceleds')->group(function () {
            Route::controller(OrderCanceledController::class)->group(function () {
                Route::get('/show/{id}', 'backend_orderCanceleds_show')->name('backend.orderCanceleds.show');
            }); 
        });

        // Start Route des transactions 
        Route::prefix('/dashboard/transactions')->group(function () {
            Route::controller(TransactionController::class)->group(function () {
                Route::get('/index', 'backend_transactions_index')->name('backend.transactions.index');
                Route::get('/show/{token}', 'backend_transactions_show')->name('backend.transactions.show');
                Route::get('/edit/{token}', 'backend_transactions_edit')->name('backend.transactions.edit');
                Route::put('/update/{token}', 'backend_transactions_update')->name('backend.transactions.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_transactions_destroy')->name('backend.transactions.destroy');
                });  
            });
        }); 
        // End Route des transactions

        // Start Route des orderDeliveries 
        Route::prefix('/dashboard/orderDeliveries')->group(function () {
            Route::controller(OrderDeliverieController::class)->group(function () {
                Route::get('/index', 'backend_orderDeliveries_index')->name('backend.orderDeliveries.index');
                Route::get('/show/{token}', 'backend_orderDeliveries_show')->name('backend.orderDeliveries.show');
                Route::get('/edit/{token}', 'backend_orderDeliveries_edit')->name('backend.orderDeliveries.edit');
                Route::put('/update/{token}', 'backend_orderDeliveries_update')->name('backend.orderDeliveries.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::put('/updateStatus/{token}', 'backend_orderDeliveries_updateStatus')->name('backend.orderDeliveries.updateStatus');
                    Route::delete('/destroy/{token}', 'backend_orderDeliveries_destroy')->name('backend.orderDeliveries.destroy');
                });  
            });
        }); 
        // End Route des orderDeliveries

        // Start Route des deliveries 
        Route::prefix('/dashboard/deliveries')->group(function () {
            Route::controller(DeliverieController::class)->group(function () {
                Route::get('/index', 'backend_deliveries_index')->name('backend.deliveries.index');
                Route::get('/show/{token}', 'backend_deliveries_show')->name('backend.deliveries.show');
                Route::get('/edit/{token}', 'backend_deliveries_edit')->name('backend.deliveries.edit');
                Route::put('/update/{token}', 'backend_deliveries_update')->name('backend.deliveries.update');
                //Réserver uniquement aux Admins(1)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/destroy/{token}', 'backend_deliveries_destroy')->name('backend.deliveries.destroy');
                });  
            });
        }); 
        // End Route des deliveries

        // Route dépots
        Route::prefix('deposits')->group(function () {
            Route::controller(DepositController::class)->group(function () {
                Route::get('/index', 'backend_deposits_index')->name('backend.deposits.index');
                Route::get('/show/{token}', 'backend_deposits_show')->name('backend.deposits.show');
            });
        });
        // End Route dépots

        // Route des Retraits
        Route::prefix('withdrawals')->group(function () {
            Route::controller(WithdrawalController::class)->group(function () {
                Route::get('/index', 'backend_withdrawals_index')->name('backend.withdrawals.index');
                Route::get('/show/{token}', 'backend_withdrawals_show')->name('backend.withdrawals.show');
                Route::put('/update/{token}', 'backend_withdrawals_update')->name('backend.withdrawals.update');
            });
        });
        // End Route des Retraits
        
        // Route fournisseur ou Route marchand
        Route::prefix('merchants')->group(function () {
            Route::controller(MerchantApplicationController::class)->group(function () {
                Route::get('/become-merchant/index', 'backend_become_merchant_index')->name('backend.become.merchant.index');
                Route::get('/become-merchant/show/{token}', 'backend_become_merchant_show')->name('backend.become.merchant.show');
                Route::put('/become-merchant/update/{token}', 'backend_become_merchant_update')->name('backend.become.merchant.update');

                //Réserver uniquement aux Admins(1) et developpeurs(6)
                Route::middleware(['checkUserRole:1,6'])->group(function () {
                    Route::delete('/become-merchant/destroy/{token}', 'backend_become_merchant_destroy')->name('backend.merchant.applications.destroy');
                });

            });
        });
        // End Route fournisseur ou Route marchand

        // Route devenir investisseur
        Route::prefix('become-financiers')->group(function () {
            Route::controller(BecomeFinancierController::class)->group(function () {
                Route::get('/index', 'backend_become_financiers_index')->name('backend.become.financiers.index');
                Route::get('/show/{token}', 'backend_become_financiers_show')->name('backend.become.financiers.show');
                Route::put('/update/{token}', 'backend_become_financiers_update')->name('backend.become.financiers.update');
            });
        });

        // Route des Districts
        Route::prefix('districts')->group(function () {
            Route::controller(DistrictController::class)->group(function () {
                Route::get('/index', 'backend_districts_index')->name('backend.districts.index');
                Route::get('/create', 'backend_districts_create')->name('backend.districts.create');
                Route::post('/store', 'backend_districts_store')->name('backend.districts.store');
                Route::get('/show/{id}', 'backend_districts_show')->name('backend.districts.show');
                Route::get('/edit/{id}', 'backend_districts_edit')->name('backend.districts.edit');
                Route::put('/update/{id}', 'backend_districts_update')->name('backend.districts.update');
                Route::delete('/destroy/{id}', 'backend_districts_destroy')->name('backend.districts.destroy');
            });
        });
        // End Route des Districts

            //... 

                // Start Route des rewards 
                Route::prefix('/dashboard/rewards')->group(function () {
                    Route::controller(RewardController::class)->group(function () {
                        Route::get('/index', 'backend_rewards_index')->name('backend.rewards.index');
                        Route::get('/create', 'backend_rewards_create')->name('backend.rewards.create');
                        Route::post('/store', 'backend_rewards_store')->name('backend.rewards.store');
                        Route::get('/show/{token}', 'backend_rewards_show')->name('backend.rewards.show');
                        Route::get('/edit/{token}', 'backend_rewards_edit')->name('backend.rewards.edit');
                        Route::put('/update/{token}', 'backend_rewards_update')->name('backend.rewards.update');
                        //Réserver uniquement aux Admins(1)
                        Route::middleware(['checkUserRole:1,6'])->group(function () {
                            Route::delete('/destroy/{token}', 'backend_rewards_destroy')->name('backend.rewards.destroy');
                        });  
                        // ...
                        Route::get('/claims/{token}', 'backend_rewards_claims')->name('backend.rewards.claims');
                        // ...
                    });
                }); 
                // End Route des rewards

                // Start Route des claims 
                Route::prefix('/dashboard/claims')->group(function () {
                    Route::controller(ClaimController::class)->group(function () {
                        Route::get('/index', 'backend_claims_index')->name('backend.claims.index');
                        Route::get('/show/{token}', 'backend_claims_show')->name('backend.claims.show');
                        Route::get('/edit/{token}', 'backend_claims_edit')->name('backend.claims.edit');
                        Route::put('/update/{token}', 'backend_claims_update')->name('backend.claims.update');
                        //Réserver uniquement aux Admins(1)
                        Route::middleware(['checkUserRole:1,6'])->group(function () {
                            Route::delete('/destroy/{token}', 'backend_claims_destroy')->name('backend.claims.destroy');
                        });  
                    });
                }); 
                // End Route des claims
    });









    // Route Community Management ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Route Community Management ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Route Community Management ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Route Community Management ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Route Community Management ///////////////////////////////
    Route::middleware('auth', 'checkUserRole:5')->group(function () {
        // Start Route mains 
        Route::controller(MainController::class)->group(function () {
            Route::get('/community/index', 'community_index')->name('community.index');
        });
        // End Route mains 

        // Start Route USERS (SHOW)
        Route::prefix('/community/users')->group(function () {
            Route::controller(UserController::class)->group(function () {
                Route::get('/index', 'community_users_index')->name('community.users.index');
                Route::get('/show/{token}', 'community_users_show')->name('community.users.show');
                // ...
                Route::get('/faqs/{token}', 'community_users_faqs')->name('community.users.faqs');
                Route::get('/blogs/{token}', 'community_users_blogs')->name('community.users.blogs');
                Route::get('/comments/{token}', 'community_users_comments')->name('community.users.comments');
                Route::get('/replies/{token}', 'community_users_replies')->name('community.users.replies');
                // ...
            });
        });

        // Start Route des categories 
        Route::prefix('/community/categories')->group(function () {
            Route::controller(CategoryController::class)->group(function () {
                Route::get('/index', 'community_categories_index')->name('community.categories.index');
                Route::get('/create', 'community_categories_create')->name('community.categories.create');
                Route::get('/show/{token}', 'community_categories_show')->name('community.categories.show');
                Route::get('/edit/{token}', 'community_categories_edit')->name('community.categories.edit');
     
                // ...
                Route::get('/blogs/{token}', 'community_categories_blogs')->name('community.categories.blogs');
                // ...
            });
        }); 
        // End Route des categories 

        // Start Route des tags 
        Route::prefix('/community/tags')->group(function () {
            Route::controller(TagController::class)->group(function () {
                Route::get('/index', 'community_tags_index')->name('community.tags.index');
                Route::get('/create', 'community_tags_create')->name('community.tags.create');
                Route::get('/edit/{token}', 'community_tags_edit')->name('community.tags.edit');
                // ...
                Route::get('/blogs/{token}', 'community_tags_blogs')->name('community.tags.blogs');
                // ...
            });
        }); 
        // End Route tags 

        // Start Route des blogs 
        Route::prefix('/community/blogs')->group(function () {
            Route::controller(BlogController::class)->group(function () {
                Route::get('/index', 'community_blogs_index')->name('community.blogs.index');
                Route::get('/create', 'community_blogs_create')->name('community.blogs.create');
                Route::post('/store', 'community_blogs_store')->name('community.blogs.store');
                Route::get('/show/{token}', 'community_blogs_show')->name('community.blogs.show');
                Route::get('/edit/{token}', 'community_blogs_edit')->name('community.blogs.edit');
                Route::put('/update/{token}', 'community_blogs_update')->name('community.blogs.update');
                Route::get('/comments/{token}', 'community_blogs_comments')->name('community.blogs.comments');
                Route::get('/replies/{token}', 'community_blogs_replies')->name('community.blogs.replies');
                // ...
            });
        }); 
        // End Route des blogs
                
        // Start Route des comments 
        Route::prefix('/community/comments')->group(function () {
            Route::controller(CommentController::class)->group(function () {
                Route::get('/index', 'community_comments_index')->name('community.comments.index');
                Route::get('/show/{token}', 'community_comments_show')->name('community.comments.show');
                Route::put('/update/{token}', 'community_comments_update')->name('community.comments.update');     
                // ...
                Route::get('/replies/{token}', 'community_comments_replies')->name('community.comments.replies');
                // ...
            });
        }); 
        // End Route des comments

        // Start Route des replies 
        Route::prefix('/community/replies')->group(function () {
            Route::controller(ReplyController::class)->group(function () {
                Route::get('/index', 'community_replies_index')->name('community.replies.index');
                Route::get('/show/{token}', 'community_replies_show')->name('community.replies.show');
                Route::put('/update/{token}', 'community_replies_update')->name('community.replies.update');      
            });
        }); 
        // End Route des replies 
    });

});

require __DIR__.'/auth.php';
