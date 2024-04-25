<?php


class Modules_model extends MY_Model
{

    function __construct()
    {
        parent::__construct();
        $this->setTable('modules');
    }

    public function details($str_select = '', $aWhere = [])
    {
        if ($str_select == '')
        {
            $str_select = 't1.*,t2.title as group_name';
        }
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'modules as t1');
        $this->db->join(tbl_prefix() . 'module_group as t2', 't1.group_id=t2.id', 'LEFT');
        $this->db->where($aWhere);
        $res = $this->db->get()->row();
        return $res;
    }

    public function list($str_select = '', $aWhere = [])
    {
        if ($str_select == '')
        {
            $str_select = 't1.*,t2.title as group_name';
        }
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'modules as t1');
        $this->db->join(tbl_prefix() . 'module_group as t2', 't1.group_id=t2.id', 'LEFT');
        $this->db->where($aWhere);
        if (isset($_GET['search']))
        {
            if (isset($_GET['from_date']) && $_GET['from_date'] != '')
            {
                $this->db->where('DATE(t1.created_date) >=', date('Y-m-d', strtotime($_GET['from_date'])));
            }
            if (isset($_GET['to_date']) && $_GET['to_date'] != '')
            {
                $this->db->where('DATE(t1.created_date) <=', date('Y-m-d', strtotime($_GET['to_date'])));
            }
            $this->db->like('t1.title', $_GET['search_key']);
            $this->db->or_like('t1.url', $_GET['search_key']);
            $this->db->or_like('t2.title', $_GET['search_key']);
        }
        $this->db->order_by("id", 'desc');
        return $this->db->get()->result();
    }

    public function add()
    {

        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $editId = $this->input->post('id');
        $this->form_validation->set_rules('group_id', 'Module Group', 'required');
        $this->form_validation->set_rules('title', 'Module title', "required|valid_unique[modules,title,id,$editId]");
        $this->form_validation->set_rules('url', 'Module URL', "required|valid_unique[modules,url,id,$editId]");
        if ($this->form_validation->run())
        {
            $group_id = $this->input->post('group_id');
            $title = $this->input->post('title');
            $url = $this->input->post('url');
            $status = $this->input->post('status');
            $display_name = $this->input->post('display_name');
            $dashboard_visible= $this->input->post('dashboard_visible');
            $menu_visible= $this->input->post('menu_visible');
            $aInput = array(
                "group_id" => filterValue($group_id),
                "title" => filterValue($title),
                "status" => $status,
                "url" => filterValue($url),
                "display_name" => $display_name,
                "dashboard_visible" => $dashboard_visible,
                "menu_visible" => $menu_visible,
            );
            $_POST['rowId'] = $editId;
            parent::setTable('modules');
            $lastId = parent::save($this->tbl_name, $aInput, 'id');
            $response['msg'] = $lastId;
        }
        else
        {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    //modules file creation
    public function createModuleFiles($module_name)
    {
        //create controller file
        $this->createControllerFile($module_name);
        //Create model file
        $this->createModelFile($module_name);
        //Create view file
        $this->createViewFile($module_name);
    }

    private function createControllerFile($module_name)
    {
        $file_name = 'Admin_' . str_replace(' ', '_', strtolower($module_name)) . '.php';
        $source = APPPATH . 'modules/sample/controllers/Admin_sample.php';
        $target = APPPATH . 'modules/admin/controllers/' . $file_name;
        if (!copy($source, $target))
        {
            return "Controller not created<br/>";
        }
        else
        {
            return "Controller created : $target<br/>";
        }
    }

    private function createModelFile($module_name)
    {
        $file_name = ucwords(str_replace(' ', '_', strtolower($module_name))) . '_model.php';
        $source = APPPATH . 'modules/sample/models/Sample_model.php';
        $target = APPPATH . 'modules/admin/models/' . $file_name;
        if (!copy($source, $target))
        {
            return "Models not created<br/>";
        }
        else
        {
            return "Models created : $target<br/>";
        }
    }

    private function createViewFile($module_name)
    {
        $folder = str_replace(' ', '_', strtolower($module_name));
        $source = APPPATH . 'modules/sample/views/sample';
        $target = APPPATH . 'modules/admin/views/' . $folder;
        copyFolder($source, $target);
        return "Views created : $target<br/>";
    }

    public function updateModules()
    {
        $modules = get_rows('modules');
        // Generate the PHP code dynamically
        $phpCode = "<?php\n\n";
        $phpCode .= "/************\nModules\n***************/\n";
        foreach ($modules as $row)
        {
            $module_name = str_replace(' ', '_', strtoupper($row->title));
            $phpCode .= "const MODULE_$module_name= '$row->url';\n";
        }

        $phpCode .= "\n/************\nRoutes\n***************/\n";
        $phpCode .= "const MODULES = [\n";
        foreach ($modules as $row)
        {
            $module_name = str_replace(' ', '_', strtoupper($row->title));
            $phpCode .= "    MODULE_$module_name =>$row->id,\n";
        }
        $phpCode .= "];\n";

        // Write to the "modules.php" file
        file_put_contents(FCPATH . 'modules.php', $phpCode);
    }
}
