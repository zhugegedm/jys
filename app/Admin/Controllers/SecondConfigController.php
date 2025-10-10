<?php
namespace App\Admin\Controllers;
use Dcat\Admin\Layout\Content;
use App\Models\SecondConfig;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Controllers\AdminController;

class SecondConfigController extends AdminController
{
    
// 	public function index (Content $content)
// 	{
// 		return $content->body(view('admin.secondConfig'));
// 	}
	
	/**
     * Make a grid builder.
     *
     * @return Grid
     */
	protected function grid()
    {
        return Grid::make(new SecondConfig(), function (Grid $grid) {
            $grid->disableBatchDelete();
            $grid->seconds;
            $grid->profit_rate;
            $grid->loss_rate;
            $grid->charge_rate;
            $grid->min_amount;
            $grid->status->switch();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('seconds')->width(2);
            });
        });
    }
    
    /**
     * Make a show builder.
     *
     * @param mixed $id
     *
     * @return Show
     */
    protected function detail($id)
    {
        return Show::make($id, new SecondConfig(), function (Show $show) {
            $show->seconds;
            $show->profit_rate;
            $show->loss_rate;
            $show->charge_rate;
            $show->min_amount;
            $show->status;
        });
    }
    
    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new SecondConfig(), function (Form $form) {
            $form->number('seconds')->rules("required");
            $form->decimal('profit_rate')->rules("required");
            $form->decimal('loss_rate')->rules("required");
            $form->decimal('charge_rate')->rules("required");
            $form->decimal('min_amount')->rules("required");
            $form->switch('status')->default(1);
        });
    }
}
