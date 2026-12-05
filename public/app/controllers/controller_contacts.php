<?php
class Controller_Contacts extends Controller {
    public function action_index()
    {
    $model = new Model_Contacts();
    $projects = $model->get_data();

    $data = [
        'title' => 'Контакты',
        'projects' => $projects,
    ];

    $view = new View();
    $view->generate('contacts_view.php', 'template_view.php', $data);
    }
}