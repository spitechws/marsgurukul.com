<?php
class Home extends Base_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('HomeModel', 'oMainModel');
        $adminModels = [
            'admin/Uploads_model',
            'admin/Iqac_meetings_model',
            'admin/Contact_model',
            'admin/Department_model',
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
            'privacy-policy', 'webinar', 'college',
            'programme-and-courses', 'admission-open', 'admission-form', 'programme-and-courses'
        ];
        $view_name = in_array($page_name, $aCMS) ? 'cms' : $page_name;
        switch ($page_name) {
            case "index":
                $data['aUpcomingEvents'] = [];
                $data['aRecentActivity'] = $this->oMainModel->module(MODULE_POST)->all();
                $data['aTestimonial'] = $this->oMainModel->module(MODULE_TESTIMONIALS)->all();
                $data['aAchivements'] = $this->oMainModel->module(MODULE_ACHIEVEMENTS)->all();
                $data['aAward'] = $this->oMainModel->module(MODULE_AWARDS)->all();
                $data['aSuccessStory'] = $this->oMainModel->module(MODULE_SUCCESS_STORY)->all();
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

            case "contact":
                $this->saveEnquiry('contact');
                break;

            case "post":
                $aWhere = [];
                if (isset($_GET["id"])) {
                    $view_name = 'post-single';
                    $aWhere['id'] = $_GET['id'];
                    $data['aContentInfo'] = $this->oMainModel->postDetails($aWhere);
                }
                if (isset($_GET["cat_id"])) {
                    $aWhere['category_id'] = $_GET['category_id'];
                }
                $data['aPostCategory'] = get_rows('category', ['module_id' => MODULES[MODULE_POST]]);
                $data['aPost'] = $this->oMainModel->postList($aWhere);
                break;

            case "meritlist":
                $data['aMerit'] = $this->oMainModel->merit_list();
                break;

            case "college-ssr":
                $data['aSsr'] = $this->oMainModel->ssr_list();
                break;

            case "admission-lists":
                $data['aAdmissionList'] = $this->oMainModel->admission_list();
                break;

            case "news":
                $data['aNews'] = $this->oMainModel->news_list();
                break;

            case "important-links":
                $data['aLinks'] = $this->oMainModel->links_list();
                break;

            case "feedback":
                if (isset($_POST['submitform']) && $_POST['submitform'] != "") {
                    $res = $this->oMainModel->feedback();
                    if ($res['status'] == "1") {
                        set_message($res['message']);
                    } else {
                        set_message($res['message'], 'e');
                    }
                    redirect(base_url() . "feedback/");
                }
                break;


            case "teaching-staff":
                $data['aFaculty'] = get_rows('contact', ['category' => Contact_model::CATEGORY_TEACHING_STAFF]);
                break;

            case "academic-calender":
                $data['aPDF'] = $this->Uploads_model->list(['category' => Uploads_model::CATEGORY_ACADEMIC_CALENDAR]);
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
                break;
            case "":
                break;
            case "director":
                break;
            case "disclosure":
                $data['aGallery'] = $this->oMainModel->module(MODULE_CONTACT)->all();
                break;
            case "academic-staff":
                $data['aGallery'] = $this->oMainModel->module(MODULE_CONTACT)->all();
                break;
            case "admission-policy":
                break;

            case "fees":
                break;
            case "mess-fees":
                break;

            case "location":
                break;
            case "career":
                break;

            case "facilities":
                if (!empty($_GET['category'])) {
                    $id = slugToId(MODULE_FACILITIES, $_GET['category']);
                    $data['aFacility'] = $this->oMainModel->module(MODULE_FACILITIES)->details(['id' => $id]);
                }
                break;
            case "gallery":
                $selectedGallery = '';
                $data['aGallery'] = $this->oMainModel->module(MODULE_GALLERY)->all(['parent_id' => 0]);
                if (!empty($_GET['category'])) {
                    $selectedGallery = $_GET['category'];
                    $parent_id = slugToId(MODULE_GALLERY, $category);
                    $data['aGalleryImages'] = $this->oMainModel->module(MODULE_GALLERY)->all(['parent_id' => $parent_id]);
                }
                $data['selectedGallery'] = $selectedGallery;
                break;
            case "smart-classroom":
                break;
            case "labs":
                break;
            case "labs":
                break;
            case "labs":
                break;
            case "sports":
                break;
            case "transport":
                break;
            case "library":
                break;
            default:
                $view_name = 'cms';
                break;
        }
        loadHomeView($view_name, $data);
    }


    public function saveEnquiry($url)
    {
        if (!empty($_POST['submit'])) {
            $response = $this->oMainModel->saveEnquiry();
            if ($response['is_error'] == 0) {
                set_message('Thanks for submitting enquiry, we will contact you soon.');
            } else {
                set_message($response['msg'], 'e');
            }
            redirect(base_url() . $url);
        }
    }
}
