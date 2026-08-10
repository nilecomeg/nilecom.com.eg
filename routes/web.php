<?php
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\Controller;


// Admin \\
Auth::routes();
Route::get('/markAsRead', function(){
    Auth::guard('admins')->user()->unreadNotifications->markAsRead();
    return redirect()->back();
})->name('markAsRead');
Route::group(['prefix' => 'auth' , 'namespace' => 'App\Http\Controllers\Auth'], function () {
    Route::post('sitelogout', 'LogoutController@sitelogout')->name('sitelogout');
    Route::get('/{provider}', 'LoginController@redirectToProvider')->name('login.provider');
    Route::get('/{provider}/callback', 'LoginController@handleProviderCallback');
});
Route::group(['prefix' => 'admin', 'namespace' => 'App\Http\Controllers\Admin'], function () {
    Route::group(['middleware' => 'auth'], function () {
        Route::get('/', 'HomeController@dashboard')->name('dashboard');
        Route::get('/student/{id}', 'HomeController@student')->name('admin.student');
        Route::get('/contacts', 'HomeController@contacts')->name('contacts');
        Route::get('/FactoryContacts', 'HomeController@factoryContacts')->name('factoryContacts');
        Route::get('/EventContacts', 'HomeController@eventContacts')->name('eventContacts');
        Route::get('/deleteMessage', 'HomeController@destroyMessage')->name('message.destroy');
        Route::get('/factorydeleteMessage', 'HomeController@factorydeleteMessage')->name('factory.message.destroy');
        Route::get('/eventdeleteMessage', 'HomeController@eventdeleteMessage')->name('event.message.destroy');
        Route::get('/subscribers', ['as' => 'list.subscribers', 'uses' => 'HomeController@subscribers']);

        Route::group(['prefix' => 'products', 'namespace' => 'Products'], function () {
            Route::get('/', ['as' => 'admin.products', 'uses' => 'ProductsController@index']);
            Route::get('/add', ['as' => 'products.add', 'uses' => 'ProductsController@add']);
            Route::post('/insert', ['as' => 'products.insert', 'uses' => 'ProductsController@insert']);
            Route::post('/draft', ['as' => 'products.draft', 'uses' => 'ProductsController@draft']);
            Route::get('/edit/{id}', ['as' => 'products.edit', 'uses' => 'ProductsController@edit']);
            Route::post('/update', ['as' => 'products.update', 'uses' => 'ProductsController@update']);
            Route::post('/updateDraft', ['as' => 'products.updateDraft', 'uses' => 'ProductsController@updateDraft']);
            Route::get('/delete', ['as' => 'product.destroy', 'uses' => 'ProductsController@destroy']);
            Route::get('/deleteImage/{id}', ['as' => 'product.deleteImage', 'uses' => 'ProductsController@deleteImage']);
            Route::post('/publish/{id}', ['as' => 'product.publish', 'uses' => 'ProductsController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'product.unpublish', 'uses' => 'ProductsController@unpublish']);
            Route::get('/products-gallery', ['as' => 'products.gallery', 'uses' => 'ProductsController@galleryy']);
            Route::get('/gallery/{id}', ['as' => 'admin.gallery', 'uses' => 'ProductsController@gallery']);
            Route::get('/colors/{id}', ['as' => 'products.colors', 'uses' => 'ProductsController@colors']);
            Route::post('/addColor', ['as' => 'color.insert', 'uses' => 'ProductsController@addColor']);
            Route::post('/addImages', ['as' => 'ajaxdata.addImages', 'uses' => 'ProductsController@addImages']);
            Route::get('/removeImages/{id}', ['as' => 'ajaxdata.removeImages', 'uses' => 'ProductsController@removeImages']);
            Route::post('/activate-product/{id}', ['as' => 'activate.product', 'uses' => 'ProductsController@activateProduct']);
            Route::post('/deactivate-product/{id}', ['as' => 'deactivate.product', 'uses' => 'ProductsController@deactivateProduct']);
        });

		Route::group(['prefix' => 'services', 'namespace' => 'Services'], function () {
            Route::get('/', ['as' => 'admin.services', 'uses' => 'ServicesController@index']);
            Route::get('/add', ['as' => 'services.add', 'uses' => 'ServicesController@add']);
            Route::post('/insert', ['as' => 'services.insert', 'uses' => 'ServicesController@insert']);
            Route::post('/draft', ['as' => 'services.draft', 'uses' => 'ServicesController@draft']);
            Route::get('/edit/{id}', ['as' => 'services.edit', 'uses' => 'ServicesController@edit']);
            Route::post('/update', ['as' => 'services.update', 'uses' => 'ServicesController@update']);
            Route::post('/updateDraft', ['as' => 'services.updateDraft', 'uses' => 'ServicesController@updateDraft']);
            Route::get('/delete', ['as' => 'service.destroy', 'uses' => 'ServicesController@destroy']);
            Route::get('/deleteImage/{id}', ['as' => 'service.deleteImage', 'uses' => 'ServicesController@deleteImage']);
            Route::post('/publish/{id}', ['as' => 'service.publish', 'uses' => 'ServicesController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'service.unpublish', 'uses' => 'ServicesController@unpublish']);
            Route::post('/activate-service/{id}', ['as' => 'activate.service', 'uses' => 'ServicesController@activateProduct']);
            Route::post('/deactivate-service/{id}', ['as' => 'deactivate.service', 'uses' => 'ServicesController@deactivateProduct']);
        });

		Route::group(['prefix' => 'solutions', 'namespace' => 'Solutions'], function () {
            Route::get('/', ['as' => 'admin.solutions', 'uses' => 'SolutionsController@index']);
            Route::get('/add', ['as' => 'solutions.add', 'uses' => 'SolutionsController@add']);
            Route::post('/insert', ['as' => 'solutions.insert', 'uses' => 'SolutionsController@insert']);
            Route::post('/draft', ['as' => 'solutions.draft', 'uses' => 'SolutionsController@draft']);
            Route::get('/edit/{id}', ['as' => 'solutions.edit', 'uses' => 'SolutionsController@edit']);
            Route::post('/update', ['as' => 'solutions.update', 'uses' => 'SolutionsController@update']);
            Route::post('/updateDraft', ['as' => 'solutions.updateDraft', 'uses' => 'SolutionsController@updateDraft']);
            Route::get('/delete', ['as' => 'solution.destroy', 'uses' => 'SolutionsController@destroy']);
            Route::get('/deleteImage/{id}', ['as' => 'solution.deleteImage', 'uses' => 'SolutionsController@deleteImage']);
            Route::post('/publish/{id}', ['as' => 'solution.publish', 'uses' => 'SolutionsController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'solution.unpublish', 'uses' => 'SolutionsController@unpublish']);
            Route::post('/activate-solution/{id}', ['as' => 'activate.solution', 'uses' => 'SolutionsController@activateProduct']);
            Route::post('/deactivate-solution/{id}', ['as' => 'deactivate.solution', 'uses' => 'SolutionsController@deactivateProduct']);
        });

        Route::group(['prefix' => 'types', 'namespace' => 'Types'], function () {
            Route::get('/', ['as' => 'admin.types', 'uses' => 'TypesController@index']);
            Route::get('/add', ['as' => 'types.add', 'uses' => 'TypesController@add']);
            Route::post('/insert', ['as' => 'types.insert', 'uses' => 'TypesController@insert']);
            Route::get('/edit/{id}', ['as' => 'types.edit', 'uses' => 'TypesController@edit']);
            Route::post('/update', ['as' => 'types.update', 'uses' => 'TypesController@update']);
            Route::get('/delete', ['as' => 'type.destroy', 'uses' => 'TypesController@destroy']);
        });
        
        Route::group(['prefix' => 'documenttypes', 'namespace' => 'DocumentTypes'], function () {
            Route::get('/', ['as' => 'admin.documenttypes', 'uses' => 'DocumentTypesController@index']);
            Route::get('/add', ['as' => 'documenttypes.add', 'uses' => 'DocumentTypesController@add']);
            Route::post('/insert', ['as' => 'documenttypes.insert', 'uses' => 'DocumentTypesController@insert']);
            Route::get('/edit/{id}', ['as' => 'documenttypes.edit', 'uses' => 'DocumentTypesController@edit']);
            Route::post('/update', ['as' => 'documenttypes.update', 'uses' => 'DocumentTypesController@update']);
            Route::get('/delete', ['as' => 'documenttype.destroy', 'uses' => 'DocumentTypesController@destroy']);
        });
        
        Route::group(['prefix' => 'subscribers', 'namespace' => 'Subscribers'], function () {
            Route::get('/', ['as' => 'admin.subscribers', 'uses' => 'SubscribersController@index']);
            Route::get('/add', ['as' => 'subscribers.add', 'uses' => 'SubscribersController@add']);
            Route::post('/insert', ['as' => 'subscribers.insert', 'uses' => 'SubscribersController@insert']);
            Route::get('/edit/{id}', ['as' => 'subscribers.edit', 'uses' => 'SubscribersController@edit']);
            Route::post('/update', ['as' => 'subscribers.update', 'uses' => 'SubscribersController@update']);
            Route::get('/delete', ['as' => 'subscriber.destroy', 'uses' => 'SubscribersController@destroy']);
            Route::get('/send', ['as' => 'subscribers.send', 'uses' => 'SubscribersController@message']);
            Route::post('/send-message', ['as' => 'subscribers.messages', 'uses' => 'SubscribersController@send']);
            Route::get('/send-all', ['as' => 'subscribers.all', 'uses' => 'SubscribersController@messageAll']);
            Route::post('/send-messages', ['as' => 'subscribers.send.all', 'uses' => 'SubscribersController@sendMessages']);
        });

        Route::group(['prefix' => 'messages', 'namespace' => 'Messages'], function () {
            Route::get('/', ['as' => 'admin.messages', 'uses' => 'MessagesController@index']);
            Route::get('/add', ['as' => 'messages.add', 'uses' => 'MessagesController@add']);
            Route::post('/insert', ['as' => 'messages.insert', 'uses' => 'MessagesController@insert']);
            Route::get('/edit/{id}', ['as' => 'messages.edit', 'uses' => 'MessagesController@edit']);
            Route::post('/update', ['as' => 'messages.update', 'uses' => 'MessagesController@update']);
            Route::get('/delete', ['as' => 'message.destroy', 'uses' => 'MessagesController@destroy']);
            Route::get('/send', ['as' => 'messages.send', 'uses' => 'MessagesController@message']);
            Route::post('/send-message', ['as' => 'parent.messages', 'uses' => 'MessagesController@send']);
        });

        Route::group(['prefix' => 'sizes', 'namespace' => 'Sizes'], function () {
            Route::get('/', ['as' => 'admin.sizes', 'uses' => 'SizesController@index']);
            Route::get('/add', ['as' => 'sizes.add', 'uses' => 'SizesController@add']);
            Route::post('/insert', ['as' => 'sizes.insert', 'uses' => 'SizesController@insert']);
            Route::get('/edit/{id}', ['as' => 'sizes.edit', 'uses' => 'SizesController@edit']);
            Route::post('/update', ['as' => 'sizes.update', 'uses' => 'SizesController@update']);
            Route::get('/delete', ['as' => 'size.destroy', 'uses' => 'SizesController@destroy']);
        });

        Route::group(['prefix' => 'categories', 'namespace' => 'Categories'], function () {
            Route::get('/', ['as' => 'admin.categories', 'uses' => 'CategoriesController@index']);
            Route::get('/add', ['as' => 'categories.add', 'uses' => 'CategoriesController@add']);
            Route::post('/insert', ['as' => 'categories.insert', 'uses' => 'CategoriesController@insert']);
            Route::get('/edit/{id}', ['as' => 'categories.edit', 'uses' => 'CategoriesController@edit']);
            Route::post('/update', ['as' => 'categories.update', 'uses' => 'CategoriesController@update']);
            Route::get('/delete', ['as' => 'category.destroy', 'uses' => 'CategoriesController@destroy']);
        });

        Route::group(['prefix' => 'sub1', 'namespace' => 'Sub1'], function () {
            Route::get('/', ['as' => 'admin.sub1', 'uses' => 'Sub1Controller@index']);
            Route::get('/add', ['as' => 'sub1.add', 'uses' => 'Sub1Controller@add']);
            Route::post('/insert', ['as' => 'sub1.insert', 'uses' => 'Sub1Controller@insert']);
            Route::get('/edit/{id}', ['as' => 'sub1.edit', 'uses' => 'Sub1Controller@edit']);
            Route::post('/update', ['as' => 'sub1.update', 'uses' => 'Sub1Controller@update']);
            Route::get('/delete', ['as' => 'sub1.destroy', 'uses' => 'Sub1Controller@destroy']);
        });

        Route::group(['prefix' => 'sub2', 'namespace' => 'Sub2'], function () {
            Route::get('/', ['as' => 'admin.sub2', 'uses' => 'Sub2Controller@index']);
            Route::get('/add', ['as' => 'sub2.add', 'uses' => 'Sub2Controller@add']);
            Route::post('/insert', ['as' => 'sub2.insert', 'uses' => 'Sub2Controller@insert']);
            Route::get('/edit/{id}', ['as' => 'sub2.edit', 'uses' => 'Sub2Controller@edit']);
            Route::post('/update', ['as' => 'sub2.update', 'uses' => 'Sub2Controller@update']);
            Route::get('/delete', ['as' => 'sub2.destroy', 'uses' => 'Sub2Controller@destroy']);
        });

        Route::group(['prefix' => 'sub3', 'namespace' => 'Sub3'], function () {
            Route::get('/', ['as' => 'admin.sub3', 'uses' => 'Sub3Controller@index']);
            Route::get('/add', ['as' => 'sub3.add', 'uses' => 'Sub3Controller@add']);
            Route::post('/insert', ['as' => 'sub3.insert', 'uses' => 'Sub3Controller@insert']);
            Route::get('/edit/{id}', ['as' => 'sub3.edit', 'uses' => 'Sub3Controller@edit']);
            Route::post('/update', ['as' => 'sub3.update', 'uses' => 'Sub3Controller@update']);
            Route::get('/delete', ['as' => 'sub3.destroy', 'uses' => 'Sub3Controller@destroy']);
        });

        Route::group(['prefix' => 'sub4', 'namespace' => 'Sub4'], function () {
            Route::get('/', ['as' => 'admin.sub4', 'uses' => 'Sub4Controller@index']);
            Route::get('/add', ['as' => 'sub4.add', 'uses' => 'Sub4Controller@add']);
            Route::post('/insert', ['as' => 'sub4.insert', 'uses' => 'Sub4Controller@insert']);
            Route::get('/edit/{id}', ['as' => 'sub4.edit', 'uses' => 'Sub4Controller@edit']);
            Route::post('/update', ['as' => 'sub4.update', 'uses' => 'Sub4Controller@update']);
            Route::get('/delete', ['as' => 'sub4.destroy', 'uses' => 'Sub4Controller@destroy']);
        });

        Route::group(['prefix' => 'projects', 'namespace' => 'Factories'], function () {
            Route::get('/', ['as' => 'admin.factories', 'uses' => 'FactoriesController@index']);
            Route::get('/add', ['as' => 'factories.add', 'uses' => 'FactoriesController@add']);
            Route::post('/insert', ['as' => 'factories.insert', 'uses' => 'FactoriesController@insert']);
            Route::get('/edit/{id}', ['as' => 'factories.edit', 'uses' => 'FactoriesController@edit']);
            Route::post('/update', ['as' => 'factories.update', 'uses' => 'FactoriesController@update']);
            Route::get('/delete', ['as' => 'factory.destroy', 'uses' => 'FactoriesController@destroy']);
            Route::post('/publish/{id}', ['as' => 'factory.publish', 'uses' => 'FactoriesController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'factory.unpublish', 'uses' => 'FactoriesController@unpublish']);
            Route::get('/published', ['as' => 'factories.published', 'uses' => 'FactoriesController@published']);
            Route::get('/unpublished', ['as' => 'factories.unpublished', 'uses' => 'FactoriesController@unpublished']);
            Route::get('/factories-list/{id}', ['as' => 'factories.list', 'uses' => 'FactoriesController@factorylist']);
        });

        Route::group(['prefix' => 'advertising', 'namespace' => 'Advertising'], function () {
            Route::get('/', ['as' => 'admin.advertising', 'uses' => 'AdvertisingController@index']);
            Route::get('/add', ['as' => 'advertising.add', 'uses' => 'AdvertisingController@add']);
            Route::post('/insert', ['as' => 'advertising.insert', 'uses' => 'AdvertisingController@insert']);
            Route::get('/edit/{id}', ['as' => 'advertising.edit', 'uses' => 'AdvertisingController@edit']);
            Route::post('/update', ['as' => 'advertising.update', 'uses' => 'AdvertisingController@update']);
            Route::get('/delete', ['as' => 'advertising.destroy', 'uses' => 'AdvertisingController@destroy']);
            Route::post('/publish/{id}', ['as' => 'advertising.publish', 'uses' => 'AdvertisingController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'advertising.unpublish', 'uses' => 'AdvertisingController@unpublish']);
            Route::get('/published', ['as' => 'advertising.published', 'uses' => 'AdvertisingController@published']);
            Route::get('/unpublished', ['as' => 'advertising.unpublished', 'uses' => 'AdvertisingController@unpublished']);
        });

        Route::group(['prefix' => 'about', 'namespace' => 'About'], function () {
            Route::get('/', ['as' => 'admin.about', 'uses' => 'AboutController@index']);
            Route::post('/update', ['as' => 'about.update', 'uses' => 'AboutController@update']);
        });

        Route::group(['prefix' => 'articles', 'namespace' => 'Articles'], function () {
            Route::get('/', ['as' => 'admin.articles', 'uses' => 'ArticlesController@index']);
            Route::get('/add', ['as' => 'articles.add', 'uses' => 'ArticlesController@add']);
            Route::post('/insert', ['as' => 'articles.insert', 'uses' => 'ArticlesController@insert']);
            Route::get('/edit/{id}', ['as' => 'articles.edit', 'uses' => 'ArticlesController@edit']);
            Route::post('/update', ['as' => 'articles.update', 'uses' => 'ArticlesController@update']);
            Route::get('/delete', ['as' => 'article.destroy', 'uses' => 'ArticlesController@destroy']);
            Route::post('/publish/{id}', ['as' => 'article.publish', 'uses' => 'ArticlesController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'article.unpublish', 'uses' => 'ArticlesController@unpublish']);
            Route::get('/published', ['as' => 'articles.published', 'uses' => 'ArticlesController@published']);
            Route::get('/unpublished', ['as' => 'articles.unpublished', 'uses' => 'ArticlesController@unpublished']);
            Route::get('/news', ['as' => 'articles.news', 'uses' => 'ArticlesController@news']);
            Route::get('/editorial', ['as' => 'articles.editorial', 'uses' => 'ArticlesController@editorial']);
            Route::get('/reports', ['as' => 'articles.reports', 'uses' => 'ArticlesController@reports']);
            Route::get('/interview', ['as' => 'articles.interview', 'uses' => 'ArticlesController@interview']);
            Route::get('/expert', ['as' => 'articles.expert', 'uses' => 'ArticlesController@expert']);
            Route::get('/blog', ['as' => 'articles.blog', 'uses' => 'ArticlesController@blog']);
            Route::get('/industry', ['as' => 'articles.industry', 'uses' => 'ArticlesController@industry']);
            Route::get('/press-release', ['as' => 'articles.press', 'uses' => 'ArticlesController@press']);
        });
        
        Route::group(['prefix' => 'sliders', 'namespace' => 'Sliders'], function () {
            Route::get('/', ['as' => 'admin.sliders', 'uses' => 'SlidersController@index']);
            Route::get('/add', ['as' => 'sliders.add', 'uses' => 'SlidersController@add']);
            Route::post('/insert', ['as' => 'sliders.insert', 'uses' => 'SlidersController@insert']);
            Route::get('/edit/{id}', ['as' => 'sliders.edit', 'uses' => 'SlidersController@edit']);
            Route::post('/update', ['as' => 'sliders.update', 'uses' => 'SlidersController@update']);
            Route::get('/delete', ['as' => 'sliders.destroy', 'uses' => 'SlidersController@destroy']);
            Route::post('/publish/{id}', ['as' => 'sliders.publish', 'uses' => 'SlidersController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'sliders.unpublish', 'uses' => 'SlidersController@unpublish']);
            Route::get('/published', ['as' => 'sliders.published', 'uses' => 'SlidersController@published']);
            Route::get('/unpublished', ['as' => 'sliders.unpublished', 'uses' => 'SlidersController@unpublished']);
        });
        
        Route::group(['prefix' => 'home', 'namespace' => 'HomeSeo'], function () {
            Route::get('/', ['as' => 'admin.home.seo', 'uses' => 'HomeSeoController@index']);
            Route::post('/update', ['as' => 'home.seo', 'uses' => 'HomeSeoController@update']);
        });

        Route::group(['prefix' => 'about', 'namespace' => 'About'], function () {
            Route::get('/', ['as' => 'admin.about', 'uses' => 'AboutController@index']);
            Route::post('/update', ['as' => 'about.update', 'uses' => 'AboutController@update']);
        });

        Route::group(['prefix' => 'seo', 'namespace' => 'Seo'], function () {
            Route::get('/', ['as' => 'admin.seo', 'uses' => 'SeoController@index']);
            Route::post('/update', ['as' => 'seo.update', 'uses' => 'SeoController@update']);
        });
        
        Route::group(['prefix' => 'news', 'namespace' => 'News'], function () {
            Route::get('/', ['as' => 'admin.news', 'uses' => 'NewsController@index']);
            Route::get('/add', ['as' => 'news.add', 'uses' => 'NewsController@add']);
            Route::post('/insert', ['as' => 'news.insert', 'uses' => 'NewsController@insert']);
            Route::get('/edit/{id}', ['as' => 'news.edit', 'uses' => 'NewsController@edit']);
            Route::post('/update', ['as' => 'news.update', 'uses' => 'NewsController@update']);
            Route::get('/delete', ['as' => 'news.destroy', 'uses' => 'NewsController@destroy']);
            Route::post('/publish/{id}', ['as' => 'news.publish', 'uses' => 'NewsController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'news.unpublish', 'uses' => 'NewsController@unpublish']);
            Route::get('/published', ['as' => 'news.published', 'uses' => 'NewsController@published']);
            Route::get('/unpublished', ['as' => 'news.unpublished', 'uses' => 'NewsController@unpublished']);
        });

        Route::group(['prefix' => 'countries', 'namespace' => 'Countries'], function () {
            Route::get('/', ['as' => 'admin.countries', 'uses' => 'CountriesController@index']);
            Route::get('/add', ['as' => 'countries.add', 'uses' => 'CountriesController@add']);
            Route::post('/insert', ['as' => 'countries.insert', 'uses' => 'CountriesController@insert']);
            Route::get('/edit/{id}', ['as' => 'countries.edit', 'uses' => 'CountriesController@edit']);
            Route::post('/update', ['as' => 'countries.update', 'uses' => 'CountriesController@update']);
            Route::get('/delete', ['as' => 'country.destroy', 'uses' => 'CountriesController@destroy']);
        });

        Route::group(['prefix' => 'cats', 'namespace' => 'Cats'], function () {
            Route::get('/', ['as' => 'admin.cats', 'uses' => 'CatsController@index']);
            Route::get('/add', ['as' => 'cats.add', 'uses' => 'CatsController@add']);
            Route::post('/insert', ['as' => 'cats.insert', 'uses' => 'CatsController@insert']);
            Route::get('/edit/{id}', ['as' => 'cats.edit', 'uses' => 'CatsController@edit']);
            Route::post('/update', ['as' => 'cats.update', 'uses' => 'CatsController@update']);
            Route::get('/delete', ['as' => 'cat.destroy', 'uses' => 'CatsController@destroy']);
        });

        Route::group(['prefix' => 'researches', 'namespace' => 'Researches'], function () {
            Route::get('/', ['as' => 'admin.researches', 'uses' => 'ResearchesController@index']);
            Route::get('/add', ['as' => 'researches.add', 'uses' => 'ResearchesController@add']);
            Route::post('/insert', ['as' => 'researches.insert', 'uses' => 'ResearchesController@insert']);
            Route::get('/edit/{id}', ['as' => 'researches.edit', 'uses' => 'ResearchesController@edit']);
            Route::post('/update', ['as' => 'researches.update', 'uses' => 'ResearchesController@update']);
            Route::get('/delete', ['as' => 'research.destroy', 'uses' => 'ResearchesController@destroy']);
            Route::post('/publish/{id}', ['as' => 'research.publish', 'uses' => 'ResearchesController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'research.unpublish', 'uses' => 'ResearchesController@unpublish']);
            Route::get('/published', ['as' => 'researches.published', 'uses' => 'ResearchesController@published']);
            Route::get('/unpublished', ['as' => 'researches.unpublished', 'uses' => 'ResearchesController@unpublished']);
        });

        Route::group(['prefix' => 'categs', 'namespace' => 'Categs'], function () {
            Route::get('/', ['as' => 'admin.categs', 'uses' => 'CategsController@index']);
            Route::get('/add', ['as' => 'categs.add', 'uses' => 'CategsController@add']);
            Route::post('/insert', ['as' => 'categs.insert', 'uses' => 'CategsController@insert']);
            Route::get('/edit/{id}', ['as' => 'categs.edit', 'uses' => 'CategsController@edit']);
            Route::post('/update', ['as' => 'categs.update', 'uses' => 'CategsController@update']);
            Route::get('/delete', ['as' => 'categ.destroy', 'uses' => 'CategsController@destroy']);
        });

        Route::group(['prefix' => 'events', 'namespace' => 'Events'], function () {
            Route::get('/', ['as' => 'admin.events', 'uses' => 'EventsController@index']);
            Route::get('/add', ['as' => 'events.add', 'uses' => 'EventsController@add']);
            Route::post('/insert', ['as' => 'events.insert', 'uses' => 'EventsController@insert']);
            Route::get('/edit/{id}', ['as' => 'events.edit', 'uses' => 'EventsController@edit']);
            Route::post('/update', ['as' => 'events.update', 'uses' => 'EventsController@update']);
            Route::get('/delete', ['as' => 'event.destroy', 'uses' => 'EventsController@destroy']);
            Route::post('/publish/{id}', ['as' => 'events.publish', 'uses' => 'EventsController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'events.unpublish', 'uses' => 'EventsController@unpublish']);
            Route::get('/published', ['as' => 'events.published', 'uses' => 'EventsController@published']);
            Route::get('/unpublished', ['as' => 'events.unpublished', 'uses' => 'EventsController@unpublished']);
        });

        Route::group(['prefix' => 'cates', 'namespace' => 'Cates'], function () {
            Route::get('/', ['as' => 'admin.cates', 'uses' => 'CatesController@index']);
            Route::get('/add', ['as' => 'cates.add', 'uses' => 'CatesController@add']);
            Route::post('/insert', ['as' => 'cates.insert', 'uses' => 'CatesController@insert']);
            Route::get('/edit/{id}', ['as' => 'cates.edit', 'uses' => 'CatesController@edit']);
            Route::post('/update', ['as' => 'cates.update', 'uses' => 'CatesController@update']);
            Route::get('/delete', ['as' => 'cate.destroy', 'uses' => 'CatesController@destroy']);
        });

        Route::group(['prefix' => 'jobs', 'namespace' => 'Jobs'], function () {
            Route::get('/', ['as' => 'admin.jobs', 'uses' => 'JobsController@index']);
            Route::get('/add', ['as' => 'jobs.add', 'uses' => 'JobsController@add']);
            Route::post('/insert', ['as' => 'jobs.insert', 'uses' => 'JobsController@insert']);
            Route::get('/edit/{id}', ['as' => 'jobs.edit', 'uses' => 'JobsController@edit']);
            Route::post('/update', ['as' => 'jobs.update', 'uses' => 'JobsController@update']);
            Route::get('/delete', ['as' => 'job.destroy', 'uses' => 'JobsController@destroy']);
            Route::post('/publish/{id}', ['as' => 'jobs.publish', 'uses' => 'JobsController@publish']);
            Route::post('/unpublish/{id}', ['as' => 'jobs.unpublish', 'uses' => 'JobsController@unpublish']);
            Route::get('/published', ['as' => 'jobs.published', 'uses' => 'JobsController@published']);
            Route::get('/unpublished', ['as' => 'jobs.unpublished', 'uses' => 'JobsController@unpublished']);
        });


        Route::group(['prefix' => 'about', 'namespace' => 'About'], function () {
            
            Route::get('/word', ['as' => 'admin.word', 'uses' => 'AboutController@word']);
            Route::get('/who', ['as' => 'admin.who', 'uses' => 'AboutController@who']);
            Route::get('/learning', ['as' => 'admin.learning', 'uses' => 'AboutController@learning']);
            Route::get('/why', ['as' => 'admin.why', 'uses' => 'AboutController@why']);
            Route::get('/history', ['as' => 'admin.history', 'uses' => 'AboutController@history']);
            Route::get('/management', ['as' => 'admin.management', 'uses' => 'AboutController@management']);
            Route::get('/corporate', ['as' => 'admin.corporate', 'uses' => 'AboutController@corporate']);
            
            Route::post('/update-word', ['as' => 'update.word', 'uses' => 'AboutController@updateword']);
            Route::post('/update-who', ['as' => 'update.who', 'uses' => 'AboutController@updatewho']);
            Route::post('/update-learning', ['as' => 'update.learning', 'uses' => 'AboutController@updatelearning']);
            Route::post('/update-why', ['as' => 'update.why', 'uses' => 'AboutController@updatewhy']);
            Route::post('/update-history', ['as' => 'update.history', 'uses' => 'AboutController@updatehistory']);
            Route::post('/update-management', ['as' => 'update.management', 'uses' => 'AboutController@updatemanagement']);
            Route::post('/update-corporate', ['as' => 'update.corporate', 'uses' => 'AboutController@updatecorporate']);
        });

        Route::group(['prefix' => 'orders', 'namespace' => 'Orders'], function () {
            Route::get('/', ['as' => 'admin.orders', 'uses' => 'OrdersController@index']);
            Route::get('/add', ['as' => 'orders.add', 'uses' => 'OrdersController@add']);
            Route::post('/insert', ['as' => 'orders.insert', 'uses' => 'OrdersController@insert']);
            Route::get('/edit/{id}', ['as' => 'orders.edit', 'uses' => 'OrdersController@edit']);
            Route::post('/update', ['as' => 'orders.update', 'uses' => 'OrdersController@update']);
            Route::get('/delete', ['as' => 'order.destroy', 'uses' => 'OrdersController@destroy']);
            Route::post('/confirm/{id}', ['as' => 'order.confirm', 'uses' => 'OrdersController@confirm']);
            Route::post('/cancel/{id}', ['as' => 'order.cancel', 'uses' => 'OrdersController@cancel']);
        });

        Route::group(['prefix' => 'users', 'namespace' => 'Users'], function () {
            Route::get('/', ['as' => 'admin.users', 'uses' => 'UsersController@index']);
            Route::get('/add', ['as' => 'users.add', 'uses' => 'UsersController@add']);
            Route::post('/insert', ['as' => 'users.insert', 'uses' => 'UsersController@insert']);
            Route::get('/edit/{id}', ['as' => 'users.edit', 'uses' => 'UsersController@edit']);
            Route::post('/update', ['as' => 'users.update', 'uses' => 'UsersController@update']);
            Route::get('/delete', ['as' => 'user.destroy', 'uses' => 'UsersController@destroy']);
            Route::get('/message/{id}', ['as' => 'users.message', 'uses' => 'UsersController@message']);
            Route::post('/send', ['as' => 'user.send', 'uses' => 'UsersController@send']);
            Route::get('/payment/{id}', ['as' => 'students.payment', 'uses' => 'UsersController@payment']);
            Route::post('/addPayment', ['as' => 'students.addPayment', 'uses' => 'UsersController@addPayment']);
            Route::get('/edit-payment/{id}', ['as' => 'plan.edit', 'uses' => 'UsersController@plan']);
            Route::post('/edit-pay', ['as' => 'payment.edit', 'uses' => 'UsersController@editPlan']);
            Route::get('/delete-payment', ['as' => 'students.payment.destroy', 'uses' => 'UsersController@paymentDestroy']);
            Route::get('/upload-data', ['as' => 'users.upload', 'uses' => 'UsersController@upload']);
            Route::post('/insert-data', ['as' => 'users.insertData', 'uses' => 'UsersController@insertData']);
        });
        
        Route::group(['prefix' => 'children', 'namespace' => 'Children'], function () {
            Route::get('/', ['as' => 'admin.children', 'uses' => 'ChildrenController@index']);
            Route::get('/add', ['as' => 'children.add', 'uses' => 'ChildrenController@add']);
            Route::post('/insert', ['as' => 'children.insert', 'uses' => 'ChildrenController@insert']);
            Route::get('/edit/{id}', ['as' => 'children.edit', 'uses' => 'ChildrenController@edit']);
            Route::post('/update', ['as' => 'children.update', 'uses' => 'ChildrenController@update']);
            Route::get('/delete', ['as' => 'child.destroy', 'uses' => 'ChildrenController@destroy']);
            Route::get('/upload-student-docs/{id}', ['as' => 'upload.student.docs', 'uses' => 'ChildrenController@uploadDocs']);
            Route::post('/upload-student', ['as' => 'student.upload', 'uses' => 'ChildrenController@upload']);
        });
        
        Route::group(['prefix' => 'classes', 'namespace' => 'Classes'], function () {
            Route::get('/', ['as' => 'admin.classes', 'uses' => 'ClassesController@index']);
            Route::get('/add', ['as' => 'classes.add', 'uses' => 'ClassesController@add']);
            Route::post('/insert', ['as' => 'classes.insert', 'uses' => 'ClassesController@insert']);
            Route::get('/edit/{id}', ['as' => 'classes.edit', 'uses' => 'ClassesController@edit']);
            Route::post('/update', ['as' => 'classes.update', 'uses' => 'ClassesController@update']);
            Route::get('/delete', ['as' => 'class.destroy', 'uses' => 'ClassesController@destroy']);
            Route::get('/upload-docs/{id}', ['as' => 'classes.upload.docs', 'uses' => 'ClassesController@uploadDocs']);
            Route::post('/upload', ['as' => 'classes.upload', 'uses' => 'ClassesController@upload']);
        });
    });
});

//---------------------------------------------------------------------------------------------\\
Route::get('/profile', ['as' => 'profile', 'uses' => 'App\Http\Controllers\HomeController@profile']);
Route::get('/ticket/{id}', ['as' => 'order.ticket', 'uses' => 'HomeController@ticket']);
Route::get('/shipping/{id}', ['as' => 'order.shipping', 'uses' => 'HomeController@shipping']);
Route::group(['namespace' => 'App\Http\Controllers\Site'], function () {
    Route::get('/verify/{id}', ['as' => 'verify', 'uses' => 'ContactsController@verify']);
    Route::get('/resendverify/{id}/{email}', ['as' => 'resendverify', 'uses' => 'ContactsController@resendverify']);
    Route::post('/email-verify', ['as' => 'email.verify', 'uses' => 'ContactsController@emailverify']);
    Route::get('/contact-us', ['as' => 'contact', 'uses' => 'ContactsController@contact']);
    Route::post('/send-message', ['as' => 'send.message', 'uses' => 'ContactsController@sendMessage']);
    Route::post('/contact-us-now', ['as' => 'contact.insert', 'uses' => 'ContactsController@insert']);
    Route::post('/eventContact', ['as' => 'eventContact', 'uses' => 'ContactsController@eventContact']);
    Route::post('/factoryContact', ['as' => 'factoryContact', 'uses' => 'ContactsController@factoryContact']);
    Route::get('/apply-now', ['as' => 'apply', 'uses' => 'ContactsController@applyNow']);
    Route::post('/apply', ['as' => 'contact.apply', 'uses' => 'ContactsController@apply']);
    Route::post('/applyNow', ['as' => 'contact.apply.now', 'uses' => 'ContactsController@applyNows']);
    Route::post('/review', ['as' => 'review.insert', 'uses' => 'ContactsController@review']);
    Route::post('/subscriber', ['as' => 'subscriber', 'uses' => 'ContactsController@subscriber']);
    Route::get('/unsubscribe', ['as' => 'home', 'uses' => 'ContactsController@unsubscribe']);
    Route::get('/shopping-cart', ['as' => 'shopping-cart', 'uses' => 'CartController@cart']);
    Route::post('/add-to-cart', ['as' => 'add-to-cart', 'uses' => 'CartController@AddToCart']);
    Route::post('/add-to-wishlist', ['as' => 'add-to-wishlist', 'uses' => 'CartController@AddToWishlist']);
    Route::get('/remove-from-cart/{id}', ['as' => 'remove-from-cart', 'uses' => 'CartController@RemoveFromCart']);
    Route::get('/remove-from-wishlist/{id}', ['as' => 'remove-from-wishlist', 'uses' => 'CartController@RemoveFromWishlist']);
    Route::post('/update-cart', ['as' => 'update-cart', 'uses' => 'CartController@UpdateCart']);

    Route::get('/', [Controller::class, 'welcome']);
    Route::get('/home', ['as' => 'welcome', 'uses' => 'Controller@welcome']);
    Route::get('/blog', ['as' => 'blog', 'uses' => 'Controller@blog']);
    Route::get('/News', ['as' => 'news', 'uses' => 'Controller@news']);
    Route::get('/AllNews', ['as' => 'news.all', 'uses' => 'Controller@allnews']);
    Route::get('/AllEditorials', ['as' => 'editorials.all', 'uses' => 'Controller@alleditorials']);
    Route::get('/AllReports', ['as' => 'reports.all', 'uses' => 'Controller@allreports']);
    Route::get('/AllInterviews', ['as' => 'interviews.all', 'uses' => 'Controller@allinterviews']);
    Route::get('/AllExpert', ['as' => 'experts.all', 'uses' => 'Controller@allexperts']);
    Route::get('/Search-News', ['as' => 'news.search', 'uses' => 'Controller@searchnews']);
    Route::get('/admission', ['as' => 'admission', 'uses' => 'Controller@admission']);
    Route::get('/best-seller', ['as' => 'seller', 'uses' => 'Controller@seller']);
    Route::get('/About-Us', ['as' => 'about', 'uses' => 'Controller@about']);
	Route::get('/Partners', ['as' => 'partners', 'uses' => 'Controller@partners']);
	Route::get('/Customers', ['as' => 'customers', 'uses' => 'Controller@customers']);
    Route::get('/messages', ['as' => 'messages', 'uses' => 'Controller@messages']);
    Route::get('/gallery', ['as' => 'gallery', 'uses' => 'Controller@gallery']);
    Route::get('/inbox', ['as' => 'inbox', 'uses' => 'Controller@inbox']);
    Route::get('/outbox', ['as' => 'outbox', 'uses' => 'Controller@outbox']);
    Route::get('/article/{id}', ['as' => 'article', 'uses' => 'Controller@article']);
    Route::get('/Article-Category/{id}', ['as' => 'article.category', 'uses' => 'Controller@articleCategory']);
    Route::get('/blog-details', ['as' => 'blog-details', 'uses' => 'HomeController@blogdetails']);
    Route::get('/Project/{id}/{slug}', ['as' => 'product', 'uses' => 'Controller@product']);
    Route::post('/load-product', ['as' => 'loadmore.products', 'uses' => 'Controller@loadData']);
    Route::get('/Project-Category/{id}/{slug}', ['as' => 'product.category', 'uses' => 'Controller@productCategory']);
    Route::get('/book/{id}', ['as' => 'book', 'uses' => 'HomeController@book']);
    Route::get('/success/{id}', ['as' => 'success', 'uses' => 'HomeController@success']);
    Route::post('/confirm/{id}', ['as' => 'confirm', 'uses' => 'HomeController@confirm']);
    Route::get('/find', ['as' => 'find', 'uses' => 'Controller@find']);
    Route::get('/Projects', ['as' => 'products', 'uses' => 'Controller@products']);
    Route::get('/Directories', ['as' => 'directories', 'uses' => 'Controller@products']);
    Route::get('/advanced-search', ['as' => 'advanced-search', 'uses' => 'Controller@advancedSearch']);
    Route::get('/search', ['as' => 'search', 'uses' => 'Controller@search']);
    Route::get('/first-class', ['as' => 'first-class', 'uses' => 'Controller@firstClass']);
    Route::get('/vip', ['as' => 'vip', 'uses' => 'Controller@vip']);
    Route::get('/business', ['as' => 'business', 'uses' => 'Controller@business']);
    Route::get('/guide', ['as' => 'guide', 'uses' => 'Controller@guide']);
    Route::get('/code', ['as' => 'ajaxdata.code', 'uses' => 'HomeController@code']);
    Route::post('/order', ['as' => 'insert.order', 'uses' => 'HomeController@order']);
    Route::post('/order-cancelled/{id}', ['as' => 'order.cancel', 'uses' => 'HomeController@orderCancel']);
    Route::post('/order-completed/{id}', ['as' => 'order.complete', 'uses' => 'HomeController@orderComplete']);
    Route::post('/pay', ['as' => 'pay', 'uses' => 'HomeController@pay']);
    Route::get('/checkout/{id}', ['as' => 'checkout', 'uses' => 'HomeController@checkout']);
    Route::get('/job/{id}', ['as' => 'job', 'uses' => 'Controller@job']);
    Route::get('/lang/{locale}', ['as' => 'site.lang', 'uses' => 'Controller@lang']);
    Route::post('/updateUser', ['as' => 'users.updateUser', 'uses' => 'HomeController@updateUser']);
    Route::POST('/kioskstatus/{id}', 'SuccessController@kioskstatus');
    Route::get('/cardstatus', 'SuccessController@cardstatus');
    
    
    //---------------------------------------------------------------------------------------------\\
    Route::get('/', ['as' => 'welcome', 'uses' => 'Controller@welcome']);
    Route::get('/home', ['as' => 'home', 'uses' => 'HomeController@index']);
    Route::get('/sitemap', 'Controller@sitemap')->name('sitemap');
    Route::get('/Directory', ['as' => 'directory', 'uses' => 'Controller@directory']);
    Route::get('/Events', ['as' => 'events', 'uses' => 'Controller@events']);
    Route::get('/Events-List', ['as' => 'allevents', 'uses' => 'Controller@allevents']);
    Route::get('/Researches', ['as' => 'researches', 'uses' => 'Controller@researches']);
    Route::get('/Research-Category/{id}', ['as' => 'research.category', 'uses' => 'Controller@researchCategory']);
    Route::get('/Research/{id}', ['as' => 'research', 'uses' => 'HomeController@research']);
    Route::get('/Event/{id}', ['as' => 'event', 'uses' => 'Controller@event']);
    Route::get('/Jobs', ['as' => 'jobs', 'uses' => 'Controller@jobs']);
    Route::get('/policy', ['as' => 'policy', 'uses' => 'Controller@policy']);
    Route::get('/guide', ['as' => 'guide', 'uses' => 'Controller@guide']);
    Route::get('/terms', ['as' => 'terms', 'uses' => 'Controller@terms']);
    Route::get('/advertise', ['as' => 'advertise', 'uses' => 'Controller@advertise']);
    Route::get('/sign-in', ['as' => 'signin', 'uses' => 'Controller@login']);
    Route::get('/sign-up', ['as' => 'signup', 'uses' => 'Controller@register']);
    Route::post('/new-user', ['as' => 'new.user', 'uses' => 'ContactsController@newUser']);
    Route::get('/news-details/{id}', ['as' => 'news-details', 'uses' => 'HomeController@newsdetails']);
    Route::get('/factory-list/{id}', ['as' => 'factory-list', 'uses' => 'HomeController@factorylist']);
    Route::get('/factory-list-sub1/{id}', ['as' => 'factory-list-sub1', 'uses' => 'HomeController@factorylist1']);
    Route::get('/factory-list-sub2/{id}', ['as' => 'factory-list-sub2', 'uses' => 'HomeController@factorylist2']);
    Route::get('/factory-list-sub3/{id}', ['as' => 'factory-list-sub3', 'uses' => 'HomeController@factorylist3']);
    Route::get('/factory-list-sub4/{id}', ['as' => 'factory-list-sub4', 'uses' => 'HomeController@factorylist4']);
    Route::get('/factory-details/{id}', ['as' => 'factory-details', 'uses' => 'HomeController@factorydetails']);
    Route::get('/factory', ['as' => 'factory', 'uses' => 'Controller@factory']);
    Route::get('/findjob', ['as' => 'findjob', 'uses' => 'Controller@findjob']);
    Route::get('/postcv', ['as' => 'postcv', 'uses' => 'Controller@postcv']);
    Route::get('/job-details', ['as' => 'job-details', 'uses' => 'HomeController@jobdetails']);
    Route::get('/forgetpassword', ['as' => 'forgetpassword', 'uses' => 'Controller@forgetpassword']);
    Route::get('/validatepassword', ['as' => 'validatepassword', 'uses' => 'Controller@validatepassword']);
    Route::post('/forgetpasswordd', ['as' => 'forgetpasswordd', 'uses' => 'Controller@forgetpasswordd']);
    Route::get('/resetpassword/{email}', ['as' => 'resetpassword', 'uses' => 'Controller@resetpassword']);
    Route::post('/resetpassword', ['as' => 'resetpasswordd', 'uses' => 'Controller@resetpasswordd']);
    
    Route::get('/apply-now', ['as' => 'apply', 'uses' => 'ContactsController@applyNow']);
    Route::post('/apply', ['as' => 'contact.apply', 'uses' => 'ContactsController@apply']);
    Route::post('/applyNow', ['as' => 'contact.apply.now', 'uses' => 'ContactsController@applyNows']);
    Route::get('/employers', ['as' => 'employers', 'uses' => 'Controller@employers']);

    Route::get('/trash', ['as' => 'trash', 'uses' => 'Controller@trash']);
    Route::get('/restore', ['as' => 'restore', 'uses' => 'Controller@restore']);
    //Landing Pages
    Route::get('/editorial', ['as' => 'editorial', 'uses' => 'Controller@editorials']);
    Route::get('/reports', ['as' => 'reports', 'uses' => 'Controller@reports']);
    Route::get('/interviews', ['as' => 'interviews', 'uses' => 'Controller@interviews']);
    Route::get('/expert', ['as' => 'expert', 'uses' => 'Controller@expert']);
    Route::get('/search-directory', ['as' => 'search.directory', 'uses' => 'HomeController@factorysearch']);

	Route::get('/Service/{id}/{slug}', ['as' => 'service', 'uses' => 'Controller@service']);
	Route::get('/Service-Details/{id}/{slug}', ['as' => 'service.details', 'uses' => 'Controller@sservice']);
    Route::get('/Services', ['as' => 'services', 'uses' => 'Controller@services']);
    Route::get('/IgnITe-Egypt-2026', ['as' => 'nile.event', 'uses' => 'Controller@eventIgnITe']);

	Route::get('/Solution/{id}/{slug}', ['as' => 'solution', 'uses' => 'Controller@solution']);
	Route::get('/Solution-Details/{id}/{slug}', ['as' => 'solution.details', 'uses' => 'Controller@ssolution']);
    Route::get('/Solutions', ['as' => 'solutions', 'uses' => 'Controller@solutions']);

});
