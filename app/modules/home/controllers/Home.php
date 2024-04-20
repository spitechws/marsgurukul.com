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
                $data['aRecentActivity'] = $this->oMainModel->module(MODULE_POST)->all();
                $data['aTestimonial'] = $this->oMainModel->module(MODULE_TESTIMONIALS)->all();
                $data['aFaculty'] = $this->oMainModel->module(MODULE_TOP_FACULTY)->all();
                $data['aAward'] = $this->oMainModel->module(MODULE_AWARDS)->all();
                $data['aSuccessStory'] = $this->oMainModel->module(MODULE_SUCCESS_STORY)->all();
                $data['aAnnouncement'] = $this->oMainModel->module(MODULE_ANNOUNCEMENT)->all();
                $data['aBanner'] = $this->oMainModel->module(MODULE_BANNER)->all();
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

            case "download":
                $data['aDownload'] = $this->oMainModel->download_list();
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

            case "events-notification":
                $data['aEvents'] = $this->oMainModel->events_list();
                break;
            case "teaching-staff":
                $data['aFaculty'] = get_rows('contact', ['category' => Contact_model::CATEGORY_TEACHING_STAFF]);
                break;
            case "non-teaching-staff":
                $data['aFaculty'] = get_rows('contact', ['category' => Contact_model::CATEGORY_NON_TEACHING_STAFF]);
                break;
            case "iqac":
                $data['aMeeting'] = $this->Iqac_meetings_model->list();
                break;
            case "merit":
                $data['aPDF'] = $this->Uploads_model->list(['category' => Uploads_model::CATEGORY_MERIT_LIST]);
                break;
            case "academic-calender":
                $data['aPDF'] = $this->Uploads_model->list(['category' => Uploads_model::CATEGORY_ACADEMIC_CALENDAR]);
                break;
            case "admission-cell":
                $data['aCategory'] = Contact_model::CATEGORY_LIST;
                break;
            case "department":
                $department_name = slug($_GET['name']);
                $aDepartment = get_row('department', ['name' => $department_name]);
                $data['cms']->page_title = Department_model::DEPARTMENT_LIST[$aDepartment->name];
                $data['aDepartment'] = $aDepartment;
                break;
            case "college-activity":
                $view_name = 'gallery';
                $data['aGallery'] = $this->oMainModel->galleryList(['short_content' => 'college_activity']);
                break;
            case "department-activity":
                $view_name = 'gallery';
                $data['aGallery'] = $this->oMainModel->galleryList(['short_content' => 'department_activity']);
                break;
            case "academic-and-infrastructure":
                $view_name = 'gallery';
                $data['aGallery'] = $this->oMainModel->galleryList(['short_content' => 'academic_and_infrastructure']);
                break;
            case "nss":
                $view_name = 'nss';
                $data['aGallery'] = $this->oMainModel->galleryList(['short_content' => 'nss']);
                break;
            case "sports":
                $view_name = 'sports';
                $data['aGallery'] = $this->oMainModel->galleryList(['short_content' => 'sports']);
                break;
            case "library":
                $view_name = 'library';
                $data['aGallery'] = $this->oMainModel->galleryList(['short_content' => 'library']);
                break;
            case "yoga":
                $view_name = 'yoga';
                $data['aGallery'] = $this->oMainModel->galleryList(['short_content' => 'yoga']);
                break;
            case "naac":
                break;
            case "syllabus":
                break;
            case "about-college":
                break;
            case "chairman":
                break;
            case "princpal":
                break;
            case "affiliations-recognitions":
                break;
            case "student-achievement":
                break;
            case "college":
                break;
            case "webinar":
                break;
            case "fees-payment":
                break;
            case "admission-form":
                break;
            case "fee-structure":
                break;
            case "admission-guideline":
                break;
            case "code-of-conduct":
                break;
            case "merit-list":
                break;
            case "ecell":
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
