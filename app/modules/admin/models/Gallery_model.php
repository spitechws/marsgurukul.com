<?php
class Gallery_model extends Content_model
{
    public function add()
    {
        $this->form_validation->set_rules('title', 'Category Name', "required");
        if ($this->form_validation->run()) {
            $title = $this->input->post('title');
            $description = $this->input->post('long_content');
            $editId = $this->input->post('id');
            
            // Handle image upload
            $categoryImage = '';
            
            // Check if a new image file was uploaded
            if (isset($_FILES['image']['name']) && !empty($_FILES['image']['name'])) {
                // New image uploaded
                $image = fileUpload('image', 'content');
                if ($image['status']) {
                    // Check if we got a valid file name (not the default 'old_image' string)
                    if (!empty($image['file']) && $image['file'] != 'old_image' && is_string($image['file'])) {
                        $categoryImage = trim($image['file']);
                    }
                } else {
                    // Upload failed
                    $this->response['is_error'] = 1;
                    $this->response['msg'] = 'Image upload failed: ' . $image['file'];
                    return $this->response;
                }
            }
            
            // If no new image uploaded and we're editing, preserve the old image
            if (empty($categoryImage) && !empty($editId)) {
                $oldImage = $this->input->post('old_image');
                // Validate old image value
                if (!empty($oldImage) && $oldImage != 'old_image' && trim($oldImage) != '' && is_string($oldImage)) {
                    $categoryImage = trim($oldImage);
                } else {
                    // Fallback: Get existing image from database
                    $existing = get_row($this->getTable(), ['id' => $editId]);
                    if (!empty($existing->image) && trim($existing->image) != '') {
                        $categoryImage = trim($existing->image);
                    }
                }
            }

            $aInput = array(
                "title" => $title,
                "slug" => slug($title),
                "image" => $categoryImage,
                "long_content" => $description,
                "parent_id" => 0  // Categories have parent_id = 0
            );

            // A brand-new category must land at the top of the list. Since the list is
            // ordered sort_order ASC, take the current minimum and go one below it.
            // On edit the existing sort_order is left untouched so manual order survives.
            if (empty($editId)) {
                $aInput['sort_order'] = $this->nextTopSortOrder();
            }

            $lastId = $this->saveContent($aInput);
            $this->response['msg'] = $lastId;
            $this->response['is_error'] = 0;
        } else {
            $this->response['is_error'] = 1;
            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }

    public function list($select = '*', $aWhere = [])
    {
        // Explicitly select image field to ensure it's included
        $this->db->select('t1.*');
        $this->db->from(tbl_prefix() . $this->getTable() . ' as t1');
        $this->db->where($aWhere);
        $this->db->where('t1.module_id', $this->getModule()->id);
        $this->db->where('t1.parent_id', 0);  // Only categories
        if (!empty($_GET['search_key'])) {
            $this->db->like('t1.title', $_GET['search_key']);
        }
        // sort_order drives the manual sequence; id DESC is only the tie-break so that
        // rows never touched by the order controls still show newest-first.
        $this->db->order_by("t1.sort_order", 'asc');
        $this->db->order_by("t1.id", 'desc');
        $res = $this->db->get()->result();
        foreach ($res as $key => $value) {
            // Get images count for this category
            $this->db->select('count(*) as image_count');
            $this->db->from(tbl_prefix() . $this->getTable());
            $this->db->where('parent_id', $value->id);
            $countResult = $this->db->get()->row();
            $res[$key]->image_count = isset($countResult->image_count) ? $countResult->image_count : 0;
            
            // Get first few images for preview
            $this->db->select('id,image,title');
            $this->db->from(tbl_prefix() . $this->getTable());
            $this->db->where('parent_id', $value->id);
            $this->db->order_by('id', 'desc');
            $this->db->limit(5);  // Show only first 5 images in list
            $res[$key]->aImage = $this->db->get()->result();
        }
        return $res;
    }
    
    public function getCategoryImages($category_id)
    {
        $this->db->select('*');
        $this->db->from(tbl_prefix() . $this->getTable());
        $this->db->where('parent_id', $category_id);
        $this->db->order_by('id', 'desc');
        return $this->db->get()->result();
    }

    public function addImage()
    {
        $this->form_validation->set_rules('title', 'Title', "required");
        if ($this->form_validation->run()) {
            $parent_id = $this->input->post('parent_id');
            $title = $this->input->post('title');
            $image = fileUpload('image', 'content');

            if ($image['status']) {
                $aInput = array(
                    "parent_id" => $parent_id,
                    "title" => $title,
                    "image" => $image['file'],
                );
                $this->response['msg'] = $this->saveContent($aInput);
                $this->response['is_error'] = 0;
            } else {
                $this->response['is_error'] = 1;
                $this->response['msg'] = $image['file'];
            }
        } else {
            $this->response['is_error'] = 1;
            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }
    
    public function addMultipleImages()
    {
        $parent_id = $this->input->post('parent_id');
        $uploadedImages = [];
        $errors = [];
        
        if (!empty($_FILES['images']['name'][0])) {
            $files = $_FILES['images'];
            $count = count($files['name']);
            
            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] == 0) {
                    $_FILES['image'] = array(
                        'name' => $files['name'][$i],
                        'type' => $files['type'][$i],
                        'tmp_name' => $files['tmp_name'][$i],
                        'error' => $files['error'][$i],
                        'size' => $files['size'][$i]
                    );
                    
                    $image = fileUpload('image', 'content');
                    if ($image['status']) {
                        $aInput = array(
                            "parent_id" => $parent_id,
                            "title" => $files['name'][$i],
                            "image" => $image['file'],
                        );
                        $uploadedImages[] = $this->saveContent($aInput);
                    } else {
                        $errors[] = $files['name'][$i] . ': ' . $image['file'];
                    }
                }
            }
        }
        
        if (count($uploadedImages) > 0) {
            $this->response['is_error'] = 0;
            $this->response['msg'] = count($uploadedImages) . ' image(s) uploaded successfully';
            if (count($errors) > 0) {
                $this->response['msg'] .= '. Errors: ' . implode(', ', $errors);
            }
        } else {
            $this->response['is_error'] = 1;
            $this->response['msg'] = count($errors) > 0 ? implode(', ', $errors) : 'No images uploaded';
        }
        
        return $this->response;
    }

    /**
     * Category ids in their current display order. Same ordering rules as list()
     * so what the admin sees is exactly what gets renumbered.
     *
     * @return int[]
     */
    private function orderedCategoryIds()
    {
        $this->db->select('id');
        $this->db->from(tbl_prefix() . $this->getTable());
        $this->db->where('module_id', $this->getModule()->id);
        $this->db->where('parent_id', 0);
        $this->db->order_by('sort_order', 'asc');
        $this->db->order_by('id', 'desc');
        $aRows = $this->db->get()->result();

        $aIds = [];
        foreach ($aRows as $oRow) {
            $aIds[] = (int) $oRow->id;
        }
        return $aIds;
    }

    /**
     * Value that puts a new row at the very top of an ASC-ordered list.
     *
     * @return int
     */
    private function nextTopSortOrder()
    {
        $this->db->select('MIN(sort_order) AS min_order');
        $this->db->from(tbl_prefix() . $this->getTable());
        $this->db->where('module_id', $this->getModule()->id);
        $this->db->where('parent_id', 0);
        $oRow = $this->db->get()->row();
        $min = isset($oRow->min_order) ? (int) $oRow->min_order : 0;
        return $min - 1;
    }

    /**
     * Move a category one slot up or down.
     *
     * Rather than swapping two values (which breaks when rows share a sort_order,
     * as every legacy row does at the default 0), the whole list is rebuilt with the
     * row repositioned and then renumbered 1..N. That keeps the sequence gap-free and
     * normalises duplicates on the very first move.
     *
     * @param  int    $id
     * @param  string $direction 'up' or 'down'
     * @return bool   false when nothing moved (unknown id or already at the edge)
     */
    public function moveOrder($id, $direction)
    {
        $aIds = $this->orderedCategoryIds();
        $index = array_search((int) $id, $aIds);
        if ($index === false) {
            return false;
        }

        $target = ($direction === 'up') ? $index - 1 : $index + 1;
        if ($target < 0 || $target >= count($aIds)) {
            return false;
        }

        unset($aIds[$index]);
        $aIds = array_values($aIds);
        array_splice($aIds, $target, 0, [(int) $id]);

        $this->db->trans_start();
        foreach ($aIds as $position => $rowId) {
            $this->db->update(
                tbl_prefix() . $this->getTable(),
                ['sort_order' => $position + 1],
                ['id' => $rowId]
            );
        }
        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}
