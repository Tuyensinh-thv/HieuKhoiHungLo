<?php
/**
 * RESTful API Routes for External System Integration
 * Đại học Hùng Vương (HVU) Admissions Portal
 */

$router->group(['prefix' => '/api/v1', 'middleware' => 'api_auth'], function ($router) {
    // 1. Quản lý Đào tạo (SIS)
    $router->get('/admitted-students', 'Api\\V1\\StudentApiController@getAdmittedStudents');
    $router->post('/students/sync-status', 'Api\\V1\\StudentApiController@syncStudentStatus');

    // 2. Kế toán & Thu học phí / Cổng thanh toán
    $router->get('/fee-inquiry', 'Api\\V1\\PaymentApiController@feeInquiry');
    $router->post('/payment-callback', 'Api\\V1\\PaymentApiController@paymentCallback');

    // 3. Danh mục & Thống kê tuyển sinh
    $router->get('/public/majors', 'Api\\V1\\CatalogApiController@getMajors');
    $router->get('/public/combinations', 'Api\\V1\\CatalogApiController@getCombinations');
    $router->get('/public/methods', 'Api\\V1\\CatalogApiController@getMethods');
    $router->get('/public/statistics', 'Api\\V1\\CatalogApiController@getStatistics');
});
