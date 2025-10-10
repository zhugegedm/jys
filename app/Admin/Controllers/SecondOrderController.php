<?php
namespace App\Admin\Controllers;
use Dcat\Admin\Layout\Content;
use App\Models\SecondContract;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Controllers\AdminController;

class SecondOrderController extends AdminController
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
        return Grid::make(new SecondContract(), function (Grid $grid) {
            $grid->disableBatchDelete();
            $grid->disableCreateButton();
            $grid->model()->orderByDesc("id");
            $grid->user_id;
            $grid->user_name;
            $grid->order_no;
            $grid->symbol;
            $grid->price;
            $grid->seconds->label('info');
            $grid->direction->using([-1=>'买跌',1=>'买涨'])->label([-1=>'danger',1=>'success']);
            $grid->open_price;
            $grid->close_price;
            $grid->close_status->using([0=>'未平仓',1=>'已平仓'])->label([0=>'info',1=>'success']);
            //$grid->control_status->using([0=>'默认',-1=>'输',1=>'赢'])->label([0=>'info',-1=>'danger',1=>'success']);
            $grid->status->using([0=>'默认',-1=>'输',1=>'赢'])->label([0=>'info',-1=>'danger',1=>'success']);
            $grid->service_charge;
            $grid->profit;

            $grid->close_time;
            $grid->created_time;
            $grid->control_status->select([0 => '默认', -1 => '输', 1 => '赢']);
   
            $grid->actions(function ($actions) {
                // 去掉编辑
                $actions->disableEdit();
                // 去掉查看
                $actions->disableView();
            });
            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('user_name')->width(2);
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
        return Form::make(new SecondContract(), function (Form $form) {
            $form->text('control_status');
        });
    }
}
