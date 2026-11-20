<?php
class Home extends Base_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('HomeModel', 'oMainModel');
        $adminModels = [
            'admin/Uploads_model',
            'admin/Contact_model',
            'admin/Gallery_model'
        ];
        $this->load->models($adminModels);
    }

    public function _remap($method = "index")
    {
        $rows = get_rows('cms', [], 'page_name');
        $pages = [];
        foreach ($rows as $row) {
            $pages[] = $row->page_name;
        }
        // Add hardcoded pages that don't need CMS entries
        $hardcodedPages = ['student-zone', 'parents-corner', 'teachers-corner', 'director', 'principal-message', 'admin-message', 'achievements', 'academic-staff', 'admission-policy', 'contact', 'career', 'gallery', 'facilities-detail', 'all-facilities', 'activity-detail', 'life-detail', 'blog', 'blog-detail', 'tc', 'download', 'online-admission', 'disclosure', 'academic_calendar', 'fees', 'mess-fees', 'location', 'smart-classroom', 'labs', 'sports', 'transport', 'library', 'announcement', 'event', 'achievement-detail'];
        $pages = array_merge($pages, $hardcodedPages);
        $pages = array_unique($pages);
        checkTheme();

        if (config_item('is_suspended') == "1") {
            suspended();
        } elseif (config_item('is_underconstruction') == "1") {
            underconstruction();
        } elseif (in_array($method, $pages)) {
            $this->page($method);
        } else {
            pageNotFound("CMS Entry not found");
        }
    }


    public function page($page_name)
    {
        $data = $this->loadCommonData($page_name);
        $aCMS = [
            'privacy-policy',
            'webinar',
            'college',
            'programme-and-courses',
            'admission-open',
            'admission-form',
            'programme-and-courses'
        ];
        $view_name = in_array($page_name, $aCMS) ? 'cms' : $page_name;
        switch ($page_name) {
            case "index":
                $data['aUpcomingEvents'] = $this->oMainModel->module(MODULE_EVENTS)->all();
                $data['aTestimonial'] = $this->oMainModel->module(MODULE_TESTIMONIALS)->all();
                $data['aAchivements'] = $this->oMainModel->module(MODULE_ACHIEVEMENTS)->all();
                $data['aAnnouncement'] = $this->oMainModel->module(MODULE_ANNOUNCEMENT)->all();
                $data['aBanner'] = $this->oMainModel->module(MODULE_BANNER)->all();
                $data['aGalleryImages'] = $this->oMainModel->module(MODULE_GALLERY)->all(['parent_id >' => 0]);
                break;

            case "category":
                if (isset($_GET['category'])) {
                    $category_id = base64_decode($_GET['category']);
                }
                $data['aCategoryDetails'] = get_row('category', array("category_id" => $category_id));
                break;

            case "tc":
                $view_name = 'tc';
                $data['aTc'] = $this->oMainModel->module(MODULE_TC)->all();
                break;

            case "download":
                $view_name = 'download';
                $data['aDownload'] = $this->oMainModel->module(MODULE_DOWNLOAD)->all();
                break;
            case "achievements":
                $view_name = 'achievements';
                $data['aAchievements'] = $this->oMainModel->module(MODULE_ACHIEVEMENTS)->all();
                break;
            case "online-admission":
                $this->saveAdmission('online-admission');
                break;

            case "director":
                break;
            case "principal-message":
                break;
            case "admin-message":
                break;
            case "student-zone":
                break;
            case "parents-corner":
                break;
            case "teachers-corner":
                break;
            case "disclosure":
                break;
            case "academic-staff":
                $data['aTeacher'] = get_rows('contact');
                break;
            case "admission-policy":
                break;

            case "academic_calendar":
                break;
            case "fees":
                break;
            case "mess-fees":
                break;

            case "location":
                break;
            case "career":
                break;

            case "facilities-detail":
                $view_name = 'facilities-detail';
                if (!empty($_GET['category'])) {
                    $id = slugToId(MODULE_FACILITIES, $_GET['category']);
                    $data['aFacility'] = $this->oMainModel->module(MODULE_FACILITIES)->details(['id' => $id]);
                }
                break;
            case "all-facilities":
                $view_name = 'all-facilities';
                break;
            case "activity-detail":
                $view_name = 'activity-detail';
                if (!empty($_GET['category'])) {
                    $id = slugToId(MODULE_ACTIVITIES, $_GET['category']);
                    $data['aActivity'] = $this->oMainModel->module(MODULE_ACTIVITIES)->details(['id' => $id]);
                }
                break;
            case "life-detail":
                $view_name = 'life-detail';
                if (!empty($_GET['category'])) {
                    $id = slugToId(MODULE_LIFE_AT_GIS, $_GET['category']);
                    $data['aLifeItem'] = $this->oMainModel->module(MODULE_LIFE_AT_GIS)->details(['id' => $id]);
                }
                break;
            case "blog":
                $view_name = 'blog';
                if (!empty($_GET['category'])) {
                    $catId = slugToId(MODULE_BLOGS, $_GET['category']);
                    $data['aBlogCategory'] = $this->oMainModel->module(MODULE_BLOGS)->details(['id' => $catId]);
                    // Load blog posts under this category
                    $this->db->where('module_id', MODULES[MODULE_BLOGS]);
                    $this->db->where('parent_id', (int) $catId);
                    $this->db->where('status', 1);
                    $this->db->order_by('date', 'DESC');
                    $this->db->order_by('id', 'DESC');
                    $data['aBlogPosts'] = $this->db->get(tbl_prefix() . 'content')->result();
                } else {
                    // No category: show ALL blog posts from all categories
                    $data['aBlogCategory'] = null;
                    $this->db->where('module_id', MODULES[MODULE_BLOGS]);
                    $this->db->where('parent_id >', 0);
                    $this->db->where('status', 1);
                    $this->db->order_by('date', 'DESC');
                    $this->db->order_by('id', 'DESC');
                    $data['aBlogPosts'] = $this->db->get(tbl_prefix() . 'content')->result();
                }
                break;
            case "blog-detail":
                $view_name = 'blog-detail';
                if (!empty($_GET['id'])) {
                    $blogId = (int) $_GET['id'];
                    $data['aBlogPost'] = $this->oMainModel->module(MODULE_BLOGS)->details(['id' => $blogId]);
                    // Trending/Recent posts for sidebar (across all categories)
                    $this->db->where('module_id', MODULES[MODULE_BLOGS]);
                    $this->db->where('parent_id >', 0);
                    $this->db->where('status', 1);
                    $this->db->where('id !=', $blogId);
                    $this->db->order_by('date', 'DESC');
                    $this->db->order_by('id', 'DESC');
                    $this->db->limit(5);
                    $data['aBlogTrending'] = $this->db->get(tbl_prefix() . 'content')->result();
                }
                break;
            case "gallery":
                // Same sequence as the admin grid: manual sort_order first, id DESC only
                // as the tie-break for rows that were never reordered.
                $this->db->select('*');
                $this->db->from(tbl_prefix() . 'content');
                $this->db->where(['parent_id' => 0, 'module_id' => MODULES[MODULE_GALLERY]]);
                $this->db->order_by('sort_order', 'ASC');
                $this->db->order_by('id', 'DESC');
                $data['aGallery'] = $this->db->get()->result();
                break;
            case "smart-classroom":
                break;
            case "labs":
                break;
            case "labs":
                break;
            case "contact":
                break;
            case "sports":
                break;
            case "transport":
                break;
            case "library":
                break;
            case "announcement":
                $view_name = 'content-detail';
                if (!empty($_GET['id'])) {
                    $data['aDetail'] = get_row('content', ['id' => (int)$_GET['id'], 'module_id' => MODULES[MODULE_ANNOUNCEMENT]]);
                }
                $data['detailType'] = 'announcement';
                $data['backUrl'] = base_url();
                break;
            case "event":
                $view_name = 'content-detail';
                if (!empty($_GET['id'])) {
                    $data['aDetail'] = get_row('content', ['id' => (int)$_GET['id'], 'module_id' => MODULES[MODULE_EVENTS]]);
                }
                $data['detailType'] = 'event';
                $data['backUrl'] = base_url();
                break;
            case "achievement-detail":
                $view_name = 'content-detail';
                if (!empty($_GET['id'])) {
                    $data['aDetail'] = get_row('content', ['id' => (int)$_GET['id'], 'module_id' => MODULES[MODULE_ACHIEVEMENTS]]);
                }
                $data['detailType'] = 'achievement';
                $data['backUrl'] = base_url('achievements');
                break;
            default:
                $view_name = 'cms';
                break;
        }
        loadHomeView($view_name, $data);
    }


    public function saveAdmission($url)
    {
        if (!empty($_POST['submit'])) {
            $response = $this->oMainModel->saveAdmission();
            if ($response['is_error'] == 0) {
                set_message('Thanks for submitting enquiry, we will contact you soon.');
            } else {
                set_message($response['msg'], 'e');
            }
            redirect(base_url($url));
        }
    }
}
