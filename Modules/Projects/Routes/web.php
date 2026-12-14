<?php

use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DiscussionCategoryController;
use App\Http\Controllers\DiscussionController;
use App\Http\Controllers\DiscussionFilesController;
use App\Http\Controllers\DiscussionReplyController;
use App\Http\Controllers\ProjectCalendarController;
use App\Http\Controllers\ProjectCategoryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectFileController;
use App\Http\Controllers\ProjectMemberController;
use App\Http\Controllers\ProjectMilestoneController;
use App\Http\Controllers\ProjectNoteController;
use App\Http\Controllers\ProjectRatingController;
use App\Http\Controllers\ProjectTemplateController;
use App\Http\Controllers\ProjectTemplateMemberController;
use App\Http\Controllers\ProjectTemplateSubTaskController;
use App\Http\Controllers\ProjectTemplateTaskController;
use App\Http\Controllers\ProjectTimelogBreakController;
use App\Http\Controllers\TaskLabelController;
use Illuminate\Support\Facades\Route;
use Modules\Purchase\Http\Controllers\PurchaseOrderController;

Route::group(['middleware' => 'auth', 'prefix' => 'account'], function () {
    Route::group(['prefix' => 'timelogs'], function () {
        Route::resource('timelog-break', ProjectTimelogBreakController::class);
    });

    // In routes/web.php
    Route::get('/purchase-work-order/{po_id}', [BudgetController::class, 'approvePage'])->name('purchase-work-order.approve');
    Route::post('purchase-work-order/approve-reject', [BudgetController::class, 'approveReject'])->name('purchase-work-order.approveReject');

    Route::get('/committed-project-breakup', [BudgetController::class, 'committedProjectBreakup'])->name('committed-project.breakup');
    Route::get('/committed-project-breakupOfPo', [BudgetController::class, 'committedProjectBreakupOfPo'])->name('committed-project.breakupOfPo');
    Route::get('/actual-project-breakup', [BudgetController::class, 'actualProjectBreakup'])->name('actual-project.breakup');
    Route::get('/actual-project-breakupOfPo', [BudgetController::class, 'actualProjectBreakupOfPo'])->name('actual-project.breakupOfPo');

    Route::get('/committed-breakup/{wbs}', [BudgetController::class, 'committed_breakup'])->name('committed.breakup');
    Route::get('/committed-breakupOfPo', [BudgetController::class, 'committedBreakupOfPo'])->name('committed.breakupOfPo');
    Route::get('/actual-breakup/{wbs}', [BudgetController::class, 'actual_breakup'])->name('actual.breakup');
    Route::get('/actual-breakupOfPo', [BudgetController::class, 'actualBreakupOfPo'])->name('actual.breakupOfPo');

    Route::get('budget/add-item', [BudgetController::class, 'addItem'])->name('budget.add_item');
    Route::get('budget/checkProject', [BudgetController::class, 'checkProject'])->name('budget.checkProject');
    Route::get('budget/budgetHeads', [BudgetController::class, 'budgetHeads'])->name('budget.budgetHeads');
    Route::get('/get-sub-projects', [BudgetController::class, 'getSubProjects'])->name('get.subProjects');
    Route::get('/get-vendorList', [BudgetController::class, 'vendorList'])->name('get.vendorList');
    Route::get('/budgetHeaddetails/{id}', [BudgetController::class, 'budgetHeaddetails'])->name('budget.budgetHeaddetails');
    Route::get('/actualvereal/{id}', [BudgetController::class, 'actualvereal'])->name('budget.actualvereal');
    Route::post('/updateBudgetStatus', [BudgetController::class, 'updateBudgetStatus'])->name('updateBudgetStatus');
    Route::get('/getRejectionComment/{id}', [BudgetController::class, 'getRejectionComment'])->name('getRejectionComment');


    Route::get('/edit_budget/{id}', [BudgetController::class, 'edit_budget'])->name('budget.edit_budget');
    Route::get('/budget/download-template', [BudgetController::class, 'downloadBudgetTemplate'])->name('budget.download-template');
    
    Route::get('/budget/download-workorder-template', [BudgetController::class, 'downloadTemplateWorkorder'])->name('budget.download-workorder-template');

    Route::resource('budget', BudgetController::class)->except(['show']);


    /* PROJECTS */
    Route::resource('projectCategory', ProjectCategoryController::class);
    Route::post('projects/change-status', [ProjectController::class, 'changeProjectStatus'])->name('projects.change_status');

    Route::group(
        ['prefix' => 'projects'],
        function () {

            Route::get('getSubprojects', [ProjectController::class, 'getSubprojects'])->name('projects.getSubprojects');
            Route::get('/checkBHforproject', [ProjectController::class, 'checkBHforproject'])->name('projects.checkBHforproject');

            Route::post('budgetheads', [ProjectController::class, 'budgetheads'])->name('projects.budgetheads');
            Route::post('budgetheads/process/{budget_head_id}', [ProjectController::class, 'budgetheadsProcess'])->name('projects.budgetheads.process');
            Route::get('/budget_head_details/{id}', [ProjectController::class, 'budget_head_details'])->name('budget_head_details');
            Route::post('po/process/{orderId}', [ProjectController::class, 'poOrderProcess'])->name('purchase-order.po.process');

            Route::post('store_po_stages', [ProjectController::class, 'store_po_stages'])->name('projects.import.store_po_stages');
            Route::post('stagesPOImport', [ProjectController::class, 'stagesPOImport'])->name('projects.stagesPOImport');

            Route::get('po/stages/{orderId}', [ProjectController::class, 'importStagesPo'])->name('projects.stages.import');
            Route::post('po/stages/{orderId}/{stages}', [ProjectController::class, 'stagesProcess'])->name('projects.stages.process');

            Route::get('/get-billing-companies', [ProjectController::class, 'getBillingCompanies'])->name('get-billing-companies');

            Route::post('purchase-order/updateExcel', [PurchaseOrderController::class, 'updateExcel'])->name('purchase_order.updateExcel');


            Route::get('import', [ProjectController::class, 'importProject'])->name('projects.import');
            Route::post('import', [ProjectController::class, 'importStore'])->name('projects.import.store');
            Route::post('import/process', [ProjectController::class, 'importProcess'])->name('projects.import.process');

            Route::get('getDepartmentData', [ProjectController::class, 'getDepartmentData'])->name('projects.getDepartmentData');
            Route::post('updatePriority', [ProjectController::class, 'updatePriority'])->name('projects.updatePriority');
            Route::get('getApprovalPriorityTime', [ProjectController::class, 'getApprovalPriorityTime'])->name('projects.getApprovalPriorityTime');
            Route::post('updatePrioritySequency', [ProjectController::class, 'updatePrioritySequency'])->name('projects.updatePrioritySequency');
            Route::get('getApprovalDeptCount', [ProjectController::class, 'getApprovalDeptCount'])->name('projects.getApprovalDeptCount');

             Route::get('check_po_number', [ProjectController::class, 'check_po_number'])->name('check_po_number');
             Route::get('/get-ra-breakup', [ProjectController::class, 'getBreakup'])->name('getBreakUp');


            Route::post('assignProjectAdmin', [ProjectController::class, 'assignProjectAdmin'])->name('projects.assign_project_admin');
            Route::post('archive-restore/{id}', [ProjectController::class, 'archiveRestore'])->name('projects.archive_restore');
            Route::post('archive-delete/{id}', [ProjectController::class, 'archiveDestroy'])->name('projects.archive_delete');
            Route::get('archive', [ProjectController::class, 'archive'])->name('projects.archive');
            Route::post('apply-quick-action', [ProjectController::class, 'applyQuickAction'])->name('projects.apply_quick_action');
            Route::post('updateStatus/{id}', [ProjectController::class, 'updateStatus'])->name('projects.update_status');
            Route::post('store-pin', [ProjectController::class, 'storePin'])->name('projects.store_pin');
            Route::post('destroy-pin/{id}', [ProjectController::class, 'destroyPin'])->name('projects.destroy_pin');
            Route::post('gantt-data', [ProjectController::class, 'ganttData'])->name('projects.gantt_data');
            Route::post('invoiceList/{id}', [ProjectController::class, 'invoiceList'])->name('projects.invoice_list');
            Route::get('duplicate-project/{id}', [ProjectController::class, 'duplicateProject'])->name('projects.duplicate_project');

            Route::get('members/{id}', [ProjectController::class, 'members'])->name('projects.members');
            Route::get('pendingTasks/{id}', [ProjectController::class, 'pendingTasks'])->name('projects.pendingTasks');
            Route::get('labels/{id}', [TaskLabelController::class, 'labels'])->name('projects.labels');

            Route::post('project-members/save-group', [ProjectMemberController::class, 'storeGroup'])->name('project-members.store_group');
            Route::resource('project-members', ProjectMemberController::class);

            Route::post('files/store-link', [ProjectFileController::class, 'storeLink'])->name('files.store_link');
            Route::get('files/download/{id}', [ProjectFileController::class, 'download'])->name('files.download');
            Route::get('files/thumbnail', [ProjectFileController::class, 'thumbnailShow'])->name('files.thumbnail');
            Route::post('files/multiple-upload', [ProjectFileController::class, 'storeMultiple'])->name('files.multiple_upload');
            Route::resource('files', ProjectFileController::class);

            Route::get('milestones/byProject/{id}', [ProjectMilestoneController::class, 'byProject'])->name('milestones.by_project');
            Route::resource('milestones', ProjectMilestoneController::class);

            // Discussion category routes
            Route::resource('discussion-category', DiscussionCategoryController::class);
            Route::post('discussion/setBestAnswer', [DiscussionController::class, 'setBestAnswer'])->name('discussion.set_best_answer');
            Route::resource('discussion', DiscussionController::class);
            Route::get('discussion-reply/get-replies/{id}', [DiscussionReplyController::class, 'getReplies'])->name('discussion-reply.get_replies');
            Route::resource('discussion-reply', DiscussionReplyController::class);

            // Discussion Files
            Route::get('discussion-files/download/{id}', [DiscussionFilesController::class, 'download'])->name('discussion_file.download');
            Route::resource('discussion-files', DiscussionFilesController::class);

            // Rating routes
            Route::resource('project-ratings', ProjectRatingController::class);

            Route::get('projects/burndown/{projectId?}', [ProjectController::class, 'burndown'])->name('projects.burndown');

            /* PROJECT TEMPLATE */
            Route::post('project-template/apply-quick-action', [ProjectTemplateController::class, 'applyQuickAction'])->name('project_template.apply_quick_action');
            Route::resource('project-template', ProjectTemplateController::class);
            Route::post('project-template-members/save-group', [ProjectTemplateMemberController::class, 'storeGroup'])->name('project_template_members.store_group');
            Route::resource('project-template-member', ProjectTemplateMemberController::class);
            Route::get('project-template-task/data/{templateId?}', [ProjectTemplateTaskController::class, 'data'])->name('project_template_task.data');
            Route::resource('project-template-task', ProjectTemplateTaskController::class);
            Route::resource('project-template-sub-task', ProjectTemplateSubTaskController::class);
            Route::resource('project-calendar', ProjectCalendarController::class);

        }
    );

    Route::get('project-notes/ask-for-password/{id}', [ProjectNoteController::class, 'askForPassword'])->name('project_notes.ask_for_password');
    Route::post('project-notes/check-password', [ProjectNoteController::class, 'checkPassword'])->name('project_notes.check_password');
    Route::post('project-notes/apply-quick-action', [ProjectNoteController::class, 'applyQuickAction'])->name('project_notes.apply_quick_action');
    Route::resource('project-notes', ProjectNoteController::class);
    Route::get('projects-ajax', [ProjectController::class, 'ajaxLoadProject'])->name('get.projects-ajax');
    Route::get('get-projects', [ProjectController::class, 'getProjects'])->name('get.projects');
    Route::resource('projects', ProjectController::class);


        Route::get('create_main_project', [ProjectController::class, 'create_main_project'])->name('project.create_main_project');
    Route::post('storeMainProject', [ProjectController::class, 'storeMainProject'])->name('project.storeMainProject');
    Route::put('updateMainProject/{id}', [ProjectController::class, 'updateMainProject'])->name('project.updateMainProject');


    Route::get('group-of-company', [ProjectController::class, 'companyGroup'])->name('projects.companyGroup');
    Route::post('submitcompanyGroup', [ProjectController::class, 'submitcompanyGroup'])->name('projects.submitcompanyGroup');
    Route::put('updatecompanyGroup', [ProjectController::class, 'updatecompanyGroup'])->name('projects.updatecompanyGroup');
    Route::post('checkDuplicateCompanygroup', [ProjectController::class, 'checkDuplicateCompanygroup'])->name('projects.checkDuplicateCompanygroup');

    Route::get('billing-group-of-company', [ProjectController::class, 'billingcompanyGroup'])->name('projects.billingcompanyGroup');
    Route::post('billing-submitcompanyGroup', [ProjectController::class, 'submitbillingcompanyGroup'])->name('projects.submitbillingcompanyGroup');
    Route::put('billing-updatecompanyGroup', [ProjectController::class, 'updatebillingcompanyGroup'])->name('projects.updatebillingcompanyGroup');
    Route::post('billing-checkDuplicateCompanygroup', [ProjectController::class, 'checkDuplicatebillingCompanygroup'])->name('projects.checkDuplicatebillingCompanygroup');
    Route::get('projects.getCompanyGroup', [ProjectController::class, 'getCompanyGroup'])->name('projects.getCompanyGroup');



});
