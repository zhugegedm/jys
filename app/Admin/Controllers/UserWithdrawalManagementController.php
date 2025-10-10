<?php
namespace App\Admin\Controllers;
use Dcat\Admin\Layout\Content;
use App\Models\WithdrawalManagement;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Controllers\AdminController;

class UserWithdrawalManagementController extends AdminController
{
// 	public function index (Content $content)
// 	{
// 		return $content->body(view('admin.secondOrder'));
// 	}

	/**
     * Make a grid builder.
     *
     * @return Grid
     */
	protected function grid()
    {
        return Grid::make(new WithdrawalManagement(), function (Grid $grid) {
            $grid->actions(function (Grid\Displayers\Actions $actions) {
                //$actions->disableDelete();
                $actions->disableQuickEdit();
//                $actions->disableEdit();
                $actions->disableView();
            });
            $grid->model()->orderBy('user_id', 'ASC');
            $grid->disableCreateButton();
            $grid->disableBatchDelete();
            $grid->disableRowSelector();
            $grid->id;
            $grid->column('user_id','用户ID');
            $grid->column('type','类型')->using([1=>'虚拟币', 2=>'法币'])->label([0=>'default',1=>'success']);
            $grid->column('coin_name','币种');
            $grid->column('address','提币地址');
            $grid->column('address_note','备注');
            $grid->created_at->sortable();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('user_id', '用户ID')->width(2);
            });
        });
    }

        /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new WithdrawalManagement(), function (Form $form) {
            $form->text('user_id', '用户ID');
            $form->text('address', '提币地址');
            $form->text('address_note', '备注');
        });
    }
}
