<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/',[DashboardController::class,'index'] );
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
Route::group([
    'middleware' =>  ['auth','permission:setup-users']
],function(){
Route::resource('/profiles' , App\Http\Controllers\ProfilesController::class);
Route::put('/profiles/{id}/role-permission', [ App\Http\Controllers\ProfilesController::class, 'updateRolePermission'])->name('profiles.updateRolePermission');
});
Route::group([
    'middleware' =>  ['auth','permission:setup-customers']
],function(){
Route::resource('/customergroups' , App\Http\Controllers\ArCustomerGroupController::class);
Route::resource('/customerlists' , App\Http\Controllers\ArCustomerListController::class);
Route::post('/customer-satisfaction/store', [App\Http\Controllers\ArCustomerListController::class, 'storeSurvey'])->name('customers.storeSurvey');
Route::post('/confirmDelCustomerSurvey' , [App\Http\Controllers\ArCustomerListController::class , 'confirmDelCustomerSurvey']);
Route::get('/get-districts/{province_id}', [App\Http\Controllers\ArCustomerListController::class, 'getDistricts']);
Route::get('/get-subdistricts/{district_id}', [App\Http\Controllers\ArCustomerListController::class, 'getSubDistricts']);
Route::resource('/complaints' , App\Http\Controllers\ComplaintsController::class);
Route::post('/CancelComplaints' , [App\Http\Controllers\ComplaintsController::class , 'CancelComplaints']);
});
Route::group([
    'middleware' =>  ['auth','permission:setup-vendors']
],function(){
Route::resource('/vendorgroups' , App\Http\Controllers\ApVendorGroupController::class);
Route::resource('/vendorlists' , App\Http\Controllers\ApVendorListController::class);
Route::post('/vendors/evaluation/store', [App\Http\Controllers\ApVendorListController::class, 'storeEvaluation'])->name('vendor.evaluation.store');
Route::post('/confirmDelVendorEvaluation' , [App\Http\Controllers\ApVendorListController::class , 'confirmDelVendorEvaluation']);
});
Route::group([
    'middleware' =>  ['auth','permission:setup-products']
],function(){
Route::resource('/productgroups' , App\Http\Controllers\WhProductGroupController::class);
Route::resource('/productlists' , App\Http\Controllers\WhProductListController::class);
Route::resource('/producttypes' , App\Http\Controllers\WhProductTypeController::class);
Route::resource('/productunits' , App\Http\Controllers\WhProductUnitController::class);
Route::get('/product/get-last-running', [App\Http\Controllers\WhProductListController::class, 'getLastRunning'])->name('product.getLastRunning');
});
Route::group([
    'middleware' =>  ['auth','permission:setup-warehouses']
],function(){
Route::resource('/warehouses' , App\Http\Controllers\WhWarehouseListController::class);
});
Route::group([
    'middleware' =>  ['auth','permission:setup-accounts']
],function(){
Route::resource('/companys' , App\Http\Controllers\AccCompanyController::class);
Route::resource('/currencys' , App\Http\Controllers\AccCurrencyController::class);
Route::resource('/periods' , App\Http\Controllers\AccPeriodController::class);
Route::resource('/typevats' , App\Http\Controllers\AccTypevatController::class);
});
Route::group([
    'middleware' =>  ['auth','permission:setup-others']
],function(){
Route::resource('/countrys' , App\Http\Controllers\OtherCountryController::class);
Route::resource('/provinces' , App\Http\Controllers\OtherProvinceController::class);
Route::resource('/districts' , App\Http\Controllers\OtherDistrictController::class);
Route::resource('/sub-districts' , App\Http\Controllers\OtherSubDistrictController::class);
});
Route::group([
    'middleware' =>  ['auth','permission:menu-testing']
],function(){
// เคมี
Route::post('/confirmDelProfile' , [App\Http\Controllers\ProfilesController::class , 'confirmDelProfile']);
Route::resource('/chemicalgroups' , App\Http\Controllers\ChemicalGroupController::class);
Route::post('/confirmDelChemicalGroup' , [App\Http\Controllers\ChemicalGroupController::class , 'confirmDelChemicalGroup']);
Route::post('/getData-ChemicalGroup' , [App\Http\Controllers\ChemicalGroupController::class , 'getDataChemicalGroup']);
Route::post('/confirmDelChemicalFuntion' , [App\Http\Controllers\ChemicalGroupController::class , 'confirmDelChemicalFuntion']);
Route::resource('/chemicallists' , App\Http\Controllers\ChemicalListController::class);
Route::post('/confirmDelChemical' , [App\Http\Controllers\ChemicalListController::class , 'confirmDelChemical']);
Route::get('/chemical/functions/{group_id}', [App\Http\Controllers\ChemicalListController::class, 'getFunctions']);
Route::resource('/chemistrys' , App\Http\Controllers\ChemistryController::class);
Route::get('/chemistrys/{id}/print',[App\Http\Controllers\ChemistryController::class, 'print'])->name('chemistrys.print');
Route::get('/chemistrys/{id}/printlog',[App\Http\Controllers\ChemistryController::class, 'printlog'])->name('chemistrys.printlog');
Route::post('/confirmDelChemistryDt' , [App\Http\Controllers\ChemistryController::class , 'confirmDelChemistryDt']);
Route::post('/confirmDelChemistryHd' , [App\Http\Controllers\ChemistryController::class , 'confirmDelChemistryHd']);
Route::resource('/density-workpiece' , App\Http\Controllers\DensityWorkpiece::class);
Route::get('/get-molds', [App\Http\Controllers\DensityWorkpiece::class, 'getMolds'])->name('get.molds');
Route::get('/get-numbers', [App\Http\Controllers\DensityWorkpiece::class, 'getNumbers'])->name('get.numbers');
Route::get('/get-number-details', [App\Http\Controllers\DensityWorkpiece::class, 'getNumberDetails'])->name('get.number.details');
Route::post('/confirmDelDensityWorkpiece' , [App\Http\Controllers\DensityWorkpiece::class , 'confirmDelDensityWorkpiece']);
Route::resource('/density-workcloth' , App\Http\Controllers\DensityWorkcloth::class);
Route::post('/confirmDelDensityWorkcloth' , [App\Http\Controllers\DensityWorkcloth::class , 'confirmDelDensityWorkcloth']);
Route::get('/report/compareformulas/print/{id}',[App\Http\Controllers\ReportFormulaController::class,'PrintCompareFormula'])->name('report.compareformulas.print');
Route::get('/analyze-formulas' , [App\Http\Controllers\ReportFormulaController::class , 'AnalyzeFormulas']);
Route::post('/get-formula-detail', [App\Http\Controllers\ReportFormulaController::class, 'getFormulaDetail'])->name('report.get.formula.detail');
Route::get('/testheaders/check', [App\Http\Controllers\ReportFormulaController::class, 'checkTestHeaders'])->name('testheaders.check');
Route::resource('/receive-test' , App\Http\Controllers\ReceiveTestController::class);
Route::get('/receive-result' , [App\Http\Controllers\ReceiveTestController::class , 'ReceiveResult']);
Route::get('/receive-chart/{testId}', [App\Http\Controllers\ReceiveTestController::class, 'showChart'])->name('report.xbar');
Route::get('/receive-pt-test/{testId}', [App\Http\Controllers\ReceiveTestController::class, 'showPtTest'])->name('report.pttest');
Route::post('/pt-test/{testId}/store', [App\Http\Controllers\ReceiveTestController::class, 'storePtTest'])->name('report.pt-test.store');
Route::get('/receive-check-form/{testId}', [App\Http\Controllers\ReceiveTestController::class, 'showCheckForm'])->name('report.checkform');
Route::post('/report/daily-check/{id?}', [App\Http\Controllers\ReceiveTestController::class, 'CheckFormstore'])->name('report.daily-check.store');
Route::get('/receive-intermediate-check/{testId}', [App\Http\Controllers\ReceiveTestController::class, 'showIntermediateCheck'])->name('report.intermediatecheck');
Route::post('/report/intermediate-check/{id?}', [App\Http\Controllers\ReceiveTestController::class, 'IntermediateCheckstore'])->name('report.intermediate-check.store');
Route::post('/confirmDelReceiveTest' , [App\Http\Controllers\ReceiveTestController::class , 'confirmDelReceiveTest']);
Route::get('/receive-result/detail/{id}/edit', [App\Http\Controllers\ReceiveTestController::class, 'editDetail'])->name('receive-result.detail.edit');
Route::put('/receive-test/update-result/{id}', [App\Http\Controllers\ReceiveTestController::class, 'updateReceiveTest'])->name('receive-test.update-result');
Route::resource('/delivered' , App\Http\Controllers\DeliveredController::class);
Route::get('/delivered-test/print/{id}', [App\Http\Controllers\DeliveredController::class, 'printDocument'])->name('delivered-test.print');
// เคมี
//เครื่องวัดมือ
Route::resource('/calibrationcategorys' , App\Http\Controllers\CalibrationCategoryController::class);
Route::resource('/calibrationgroups' , App\Http\Controllers\CalibrationGroupController::class);
Route::resource('/calibrationtypes' , App\Http\Controllers\CalibrationTypeController::class);
Route::resource('/calibrationlists' , App\Http\Controllers\CalibrationListController::class);
Route::get('/calibration/get-last-running', [App\Http\Controllers\CalibrationListController::class, 'getLastRunning'])->name('calibration.getLastRunning');
Route::resource('/calibrationplans' , App\Http\Controllers\CalibrationPlanController::class);
Route::get('/calibration/calendar', [App\Http\Controllers\CalibrationPlanController::class, 'getCalibrationCalendar'])->name('calibration.calendar');
Route::resource('/calibrationchecksheets' , App\Http\Controllers\CalibrationChecksheetController::class);
Route::post('/confirmDelCalibrationChecksheets' , [App\Http\Controllers\CalibrationChecksheetController::class , 'confirmDelCalibrationChecksheets']);
//เครื่องวัดมือ
//เครื่องจักร
Route::resource('/machinerygroups' , App\Http\Controllers\MachineryGroupController::class);
Route::resource('/machinerylists' , App\Http\Controllers\MachineryListController::class);
Route::post('/CancelMachinery' , [App\Http\Controllers\MachineryListController::class , 'CancelMachinery']);
Route::resource('/machinerychecksheets' , App\Http\Controllers\MachineryChecksheetController::class);
Route::post('/confirmDelMachineryChecksheets' , [App\Http\Controllers\MachineryChecksheetController::class , 'confirmDelMachineryChecksheets']);
Route::resource('/machineryplans' , App\Http\Controllers\MachineryPlanController::class);
Route::get('/machinery/calendar', [App\Http\Controllers\MachineryPlanController::class, 'getMachineryCalendar'])->name('machinery.calendar');
Route::resource('/maintenances' , App\Http\Controllers\MaintenanceController::class);
Route::get('/repair/get-items', [App\Http\Controllers\MaintenanceController::class, 'getItems'])->name('repair.getItems');
Route::get('/repair/get-doc-no', [App\Http\Controllers\MaintenanceController::class, 'getDocNo'])->name('repair.getDocNo');
Route::post('/confirmDelMaintenances' , [App\Http\Controllers\MaintenanceController::class , 'confirmDelMaintenances']);
//เครื่องจักร
//ตรวจรับ
Route::resource('/inspection-calibration' , App\Http\Controllers\InspectionCalibrationController::class);
Route::post('/CancelInspectionCalHd' , [App\Http\Controllers\InspectionCalibrationController::class , 'CancelInspectionCalHd']);
Route::post('/CancelInspectionCalDt' , [App\Http\Controllers\InspectionCalibrationController::class , 'CancelInspectionCalDt']);
Route::resource('/inspection-machinery' , App\Http\Controllers\InspectionMachineryController::class);
Route::post('/CancelInspectionMchHd' , [App\Http\Controllers\InspectionMachineryController::class , 'CancelInspectionMchHd']);
Route::post('/CancelInspectionMchDt' , [App\Http\Controllers\InspectionMachineryController::class , 'CancelInspectionMchDt']);
Route::resource('/inspection-product' , App\Http\Controllers\InspectionProductController::class);
Route::post('/CancelInspectionPdHd' , [App\Http\Controllers\InspectionProductController::class , 'CancelInspectionPdHd']);
Route::post('/CancelInspectionPdDt' , [App\Http\Controllers\InspectionProductController::class , 'CancelInspectionPdDt']);
//ตรวจรับ
});
Route::group([
    'middleware' =>  ['auth','permission:menu-document']
],function(){
Route::resource('/master-list' , App\Http\Controllers\MasterListController::class);
Route::post('/CancelMasterList' , [App\Http\Controllers\MasterListController::class , 'CancelMasterList']);
Route::resource('/ncr' , App\Http\Controllers\NcrController::class);
Route::post('/CancelNcr' , [App\Http\Controllers\NcrController::class , 'CancelNcr']);
Route::resource('/car' , App\Http\Controllers\CarController::class);
Route::post('/CancelCar' , [App\Http\Controllers\CarController::class , 'CancelCar']);
Route::resource('/risk' , App\Http\Controllers\RiskController::class);
Route::post('/CancelRisk' , [App\Http\Controllers\RiskController::class , 'CancelRisk']);
Route::post('/CancelRiskrow' , [App\Http\Controllers\RiskController::class , 'CancelRiskrow']);
});
Route::group([
    'middleware' =>  ['auth','permission:menu-sale']
],function(){
Route::resource('/requestorders' , App\Http\Controllers\ArRequestOrderListController::class);
Route::get('/requestorder/runno', [App\Http\Controllers\ArRequestOrderListController::class, 'runNo'])->name('requestorder.runno');
Route::post('/CancelRequestOrderDoc' , [App\Http\Controllers\ArRequestOrderListController::class , 'CancelRequestOrderDoc']);
Route::post('/CancelRequestOrderDt' , [App\Http\Controllers\ArRequestOrderListController::class , 'CancelRequestOrderDt']);
Route::get('requestorders/print/{id}', [App\Http\Controllers\ArRequestOrderListController::class, 'print'])->name('requestorders.print');
Route::resource('/quotations' , App\Http\Controllers\ArQuotationListController::class);
Route::get('/quotation/runno', [App\Http\Controllers\ArQuotationListController::class, 'runNo'])->name('quotation.runno');
Route::get('/customer/address-text', [App\Http\Controllers\ArQuotationListController::class, 'addressText'])->name('customer.addressText');
Route::post('/CancelQuotationsDoc' , [App\Http\Controllers\ArQuotationListController::class , 'CancelQuotationsDoc']);
Route::get('quotations/{id}/print',[App\Http\Controllers\ArQuotationListController::class, 'print'])->name('quotations.print');
Route::resource('/invoices' , App\Http\Controllers\ArInvoiceListController::class);
Route::get('/invoice/runno', [App\Http\Controllers\ArInvoiceListController::class, 'runNo'])->name('invoice.runno');
Route::get('quotation/items', [App\Http\Controllers\ArInvoiceListController::class, 'getItems'])->name('quotation.items');
Route::post('/CancelInvoicesDoc' , [App\Http\Controllers\ArInvoiceListController::class , 'CancelInvoicesDoc']);
Route::get('invoices/{id}/print', [App\Http\Controllers\ArInvoiceListController::class, 'print'])->name('invoices.print');
Route::resource('/saleorders' , App\Http\Controllers\ArSaleOrderListController::class);
Route::get('/saleorder/runno', [App\Http\Controllers\ArSaleOrderListController::class, 'runNo'])->name('saleorder.runno');
Route::post('/CancelSaleorderDoc' , [App\Http\Controllers\ArSaleOrderListController::class , 'CancelSaleorderDoc']);
Route::get('saleorders/{id}/print', [App\Http\Controllers\ArSaleOrderListController::class,'print'])->name('saleorders.print');
});
Route::group([
    'middleware' =>  ['auth','permission:menu-purchasing']
],function(){
Route::resource('/purchaserequests' , App\Http\Controllers\ApPurchaseRequestListController::class);
Route::get('/purchaserequest/runno', [App\Http\Controllers\ApPurchaseRequestListController::class, 'runNo'])->name('purchaserequest.runno');
Route::post('/CancelPurchaseRequestDoc' , [App\Http\Controllers\ApPurchaseRequestListController::class , 'CancelPurchaseRequestDoc']);
Route::post('/CancelPurchaseRequestList' , [App\Http\Controllers\ApPurchaseRequestListController::class , 'CancelPurchaseRequestList']);
Route::resource('/purchaseorders' , App\Http\Controllers\ApPurchaseOrderListController::class);
Route::get('/purchaseorder/runno', [App\Http\Controllers\ApPurchaseOrderListController::class, 'runNo'])->name('purchaseorder.runno');
Route::get('/vendor/address-text', [App\Http\Controllers\ApPurchaseOrderListController::class, 'addressText'])->name('vendor.addressText');
Route::post('/CancelPurchaseOrderDoc' , [App\Http\Controllers\ApPurchaseOrderListController::class , 'CancelPurchaseOrderDoc']);
Route::post('/CancelPurchaseOrderList' , [App\Http\Controllers\ApPurchaseOrderListController::class , 'CancelPurchaseOrderList']);
Route::get('/purchaseorders/{id}/print', [App\Http\Controllers\ApPurchaseOrderListController::class, 'print'])->name('purchaseorders.print');
Route::resource('/purchasereceives' , App\Http\Controllers\ApPurchaseReceiveListController::class);
Route::get('/purchasereceive/runno', [App\Http\Controllers\ApPurchaseReceiveListController::class, 'runNo'])->name('purchasereceive.runno');
Route::get('purchase/items', [App\Http\Controllers\ApPurchaseReceiveListController::class, 'getItems'])->name('purchase.items');
Route::post('/CancelPurchaseReceiveDoc' , [App\Http\Controllers\ApPurchaseReceiveListController::class , 'CancelPurchaseReceiveDoc']);
});
Route::group([
    'middleware' =>  ['auth','permission:menu-warehouse']
],function(){
Route::resource('/issuestocks' , App\Http\Controllers\WhIssueStockListController::class);
Route::get('/issuestock/runno', [App\Http\Controllers\WhIssueStockListController::class, 'runNo'])->name('issuestock.runno');
Route::get('issuestock/products-by-warehouse', [App\Http\Controllers\WhIssueStockListController::class, 'getProductsByWarehouse'])->name('issuestock.productsByWarehouse');
Route::post('/CancelIssueStockDoc' , [App\Http\Controllers\WhIssueStockListController::class , 'CancelIssueStockDoc']);
Route::post('/CancelIssueStockList' , [App\Http\Controllers\WhIssueStockListController::class , 'CancelIssueStockList']);
Route::resource('/returnstocks' , App\Http\Controllers\WhReturnStockListController::class);
Route::get('/returnstock/runno', [App\Http\Controllers\WhReturnStockListController::class, 'runNo'])->name('returnstock.runno');
Route::get('returnstock/items', [App\Http\Controllers\WhReturnStockListController::class, 'getItems'])->name('returnstock.items');
Route::post('/CancelReturnStockDoc' , [App\Http\Controllers\WhReturnStockListController::class , 'CancelReturnStockDoc']);
Route::resource('/adjuststocks' , App\Http\Controllers\WhAdjustStockListController::class);
Route::get('/adjuststock/runno', [App\Http\Controllers\WhAdjustStockListController::class, 'runNo'])->name('adjuststock.runno');
Route::get('adjuststock/get-stock', [App\Http\Controllers\WhAdjustStockListController::class, 'getStock'])->name('adjuststock.getstock');
Route::post('/CancelAdjustStockDoc' , [App\Http\Controllers\WhAdjustStockListController::class , 'CancelAdjustStockDoc']);
Route::post('/CancelAdjustStockList' , [App\Http\Controllers\WhAdjustStockListController::class , 'CancelAdjustStockList']);

});
Route::group([
    'middleware' =>  ['auth','permission:menu-human']
],function(){
Route::resource('/hr' , App\Http\Controllers\HrController::class);
Route::post('/CancelHr' , [App\Http\Controllers\HrController::class , 'CancelHr']);
});
Route::group([
    'middleware' =>  ['auth','permission:report-sale']
],function(){
});
Route::group([
    'middleware' =>  ['auth','permission:report-purchasing']
],function(){
});
Route::group([
    'middleware' =>  ['auth','permission:report-warehouse']
],function(){
Route::get('/report-stock' , [App\Http\Controllers\ReportStockController::class , 'ReportStock']);
});
Route::group([
    'middleware' =>  ['auth','permission:report-testing']
],function(){
Route::get('/compare-formulas' , [App\Http\Controllers\ReportFormulaController::class , 'CompareFormulas']);
Route::post('/get-friction-chart',[App\Http\Controllers\ReportFormulaController::class,'getFrictionChart']);
Route::post('/get-brakedisc-chart', [App\Http\Controllers\ReportFormulaController::class, 'getBrakeDiscChart'])->name('report.brakedisc.chart');
Route::get('/report/compareformulas',[App\Http\Controllers\ReportFormulaController::class, 'GetCompareFormulas'])->name('report.compareformulas');
});

