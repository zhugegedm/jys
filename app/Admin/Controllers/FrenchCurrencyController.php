<?php
namespace App\Admin\Controllers;
use Dcat\Admin\Layout\Content;
use App\Models\FrenchCurrency AS FrenchCurrencyModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Controllers\AdminController;

class FrenchCurrencyController extends AdminController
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
        return Grid::make(new FrenchCurrencyModel(), function (Grid $grid) {
              $grid->actions(function (Grid\Displayers\Actions $actions) {
                //$actions->disableDelete();
                $actions->disableQuickEdit();
//                $actions->disableEdit();
                $actions->disableView();
            });
            $grid->disableBatchDelete();
            $grid->disableRowSelector();
            $grid->id;
            $grid->name;
            $grid->exchange_rate;
            $grid->icon->image('',50,50);
            $grid->status->using([0=>'停用',1=>'启用'])->label([0=>'default',1=>'success']);
            $grid->created_at->sortable();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('name')->width(2);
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
        return Form::make(new FrenchCurrencyModel(), function (Form $form) {
            $form->text('name');
            $form->text('exchange_rate');
            $form->image('icon');
            $form->switch('status')->default(1);
        });
    }
}
