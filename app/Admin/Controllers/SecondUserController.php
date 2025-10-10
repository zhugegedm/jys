<?php
namespace App\Admin\Controllers;
use Dcat\Admin\Layout\Content;
use App\Models\SecondUser;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Controllers\AdminController;

class SecondUserController extends AdminController
{
// 	public function index (Content $content)
// 	{
// 		return $content->body(view('admin.secondUser'));
// 	}
    
	/**
     * Make a grid builder.
     *
     * @return Grid
     */
	protected function grid()
    {
        return Grid::make(new SecondUser(), function (Grid $grid) {
            $grid->disableBatchDelete();
            $grid->disableCreateButton();
            $grid->user_id;
            $grid->username;
            $grid->referrer;
            $grid->pid;
            $grid->country_code;
            $grid->phone;
            $grid->email;
            $grid->invite_code;
            $grid->user_auth_level->using([0=>'未认证',1=>'初级认证',2=>'高级认证'])->dot([1=>'primary',2=>'success']);  
            $grid->is_system->using([0=>'否',1=>'是']);
            $grid->status->using([0=>'冻结',1=>'正常'])->label([0=>'danger',1=>'success']);
            $grid->trade_status->using([0=>'锁定',1=>'正常'])->label([0=>'danger',1=>'success']);
            $grid->created_at;
            $grid->control_status->select([0 => '默认', -1 => '输', 1 => '赢']);
            $grid->disableActions();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('username')->width(2);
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
        return Form::make(new SecondUser(), function (Form $form) {
            $form->text('control_status');
        });
    }
}
