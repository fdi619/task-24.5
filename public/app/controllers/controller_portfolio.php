<?php
class controller_Portfolio extends Controller {
    public function action_index()
    {
    $model = new model_Portfolio();
    $projects = $model->get_data();

    $data = [
        'title' => 'Портфолио',
        'projects' => $projects,
    ];

    $view = new View();
    $view->generate('portfolio_view.php', 'template_view.php', $data);
    }
}