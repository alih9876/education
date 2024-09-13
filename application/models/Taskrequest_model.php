<?php

/**
 * 
 */
class Taskrequest_model extends MY_model {




    public function task_request($id = null) {
        //echo $id; exit;
        if(isset($_SESSION['admin']['roles']['Teacher']))
        {
            $this->db->where("staff.id", $_SESSION['admin']['id']);
        }

        $query = $this->db->select('staff.name,staff.surname,staff.employee_id,staff_task.*')->join("staff", "staff.id = staff_task.staff_id")->where("staff.is_active", "1")->order_by("staff_task.id", "desc")->get("staff_task");
        //print_r($query->result_array()); exit;
        return $query->result_array();
    }


































    









    public function task_request_edit($id = null) {
        //echo $id; exit;
        if ($id != null) {
            $this->db->where("staff_task.id", $id);
        }

        $query = $this->db->select('staff.name,staff.surname,staff.employee_id,staff_task.*')->join("staff", "staff.id = staff_task.staff_id")->where("staff.is_active", "1")->order_by("staff_task.id", "desc")->get("staff_task");
        //print_r($query->result_array()); exit;
        return $query->result_array();
    }





	public function get_notes_by_task_id($task_id = null) {
        //echo $id; exit;
        if ($task_id != null) {
            $this->db->where("staff_task_notes.task_id", $task_id);
        }

        $query = $this->db->select('staff_task_notes.*')->order_by("staff_task_notes.id", "desc")->get("staff_task_notes");
        //print_r($query->result_array()); exit;
        return $query->result_array();
    }






    
    public function user_leave_request($id = null) {


        $query = $this->db->select('staff.name,staff.surname,staff.employee_id,staff_leave_request.*,leave_types.type')->join("staff", "staff.id = staff_leave_request.staff_id")->join("leave_types", "leave_types.id = staff_leave_request.leave_type_id")->where("staff.is_active", "1")->where("staff.id", $id)->order_by("staff_leave_request.id", "desc")->get("staff_leave_request");

        return $query->result_array();
    }

    public function allotedLeaveType($id) {

        $query = $this->db->select('staff_leave_details.*,leave_types.type,leave_types.id as typeid')->where(array('staff_id' => $id))->join("leave_types", "staff_leave_details.leave_type_id = leave_types.id")->get("staff_leave_details");

        return $query->result_array();
    }

    public function countLeavesData($staff_id, $leave_type_id) {

        $query1 = $this->db->select('sum(leave_days) as approve_leave')->where(array('staff_id' => $staff_id, 'status' => 'approve', 'leave_type_id' => $leave_type_id))->get("staff_leave_request");
        return $query1->row_array();
    }

    public function changeLeaveStatus($data, $staff_id) {
		$this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where("id", $staff_id)->update("staff_leave_request", $data);
		$message      = UPDATE_RECORD_CONSTANT." On staff leave request id ".$staff_id;
			$action       = "Update";
			$record_id    = $staff_id;
			$this->log($message, $record_id, $action);
			//======================Code End==============================

			$this->db->trans_complete(); # Completing transaction
			/*Optional*/

			if ($this->db->trans_status() === false) {
				# Something went wrong.
				$this->db->trans_rollback();
				return false;

			} else {
				//return $return_value;
			}
    }

    public function getLeaveSummary() {

        $query = $this->db->select('*')->get("staff");

        return $query->result_array();
    }





















































    function addTaskNoteRequest($data){
		$this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {

            $this->db->where("id", $data["id"]);
            $this->db->update("staff_task_notes", $data);
			$message      = UPDATE_RECORD_CONSTANT." On staff_task_notes id ".$data['id'];
			$action       = "Update";
			$record_id    = $data['id'];
			$this->log($message, $record_id, $action);
			//======================Code End==============================

			$this->db->trans_complete(); # Completing transaction
			/*Optional*/

			if ($this->db->trans_status() === false) {
				# Something went wrong.
				$this->db->trans_rollback();
				return false;

			} else {
				//return $return_value;
			}
        } else {

            $this->db->insert("staff_task_notes", $data);
			$id = $this->db->insert_id();		
			$message      = INSERT_RECORD_CONSTANT." On staff_task_notes id ".$id;
			$action       = "Insert";
			$record_id    = $id;
			$this->log($message, $record_id, $action);
			//echo $this->db->last_query();die;
			//======================Code End==============================

			$this->db->trans_complete(); # Completing transaction
			/*Optional*/

			if ($this->db->trans_status() === false) {
				# Something went wrong.
				$this->db->trans_rollback();
				return false;

			} else {
				//return $return_value;
			}
        }
    }
    function addTaskRequest($data) {
		$this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {

            $this->db->where("id", $data["id"]);
            $this->db->update("staff_task", $data);
			$message      = UPDATE_RECORD_CONSTANT." On staff Task request id ".$data['id'];
			$action       = "Update";
			$record_id    = $data['id'];
			$this->log($message, $record_id, $action);
			//======================Code End==============================

			$this->db->trans_complete(); # Completing transaction
			/*Optional*/

			if ($this->db->trans_status() === false) {
				# Something went wrong.
				$this->db->trans_rollback();
				return false;

			} else {
				//return $return_value;
			}
        } else {

            $this->db->insert("staff_task", $data);
			$id = $this->db->insert_id();		
			$message      = INSERT_RECORD_CONSTANT." On staff Task request id ".$id;
			$action       = "Insert";
			$record_id    = $id;
			$this->log($message, $record_id, $action);
			//echo $this->db->last_query();die;
			//======================Code End==============================

			$this->db->trans_complete(); # Completing transaction
			/*Optional*/

			if ($this->db->trans_status() === false) {
				# Something went wrong.
				$this->db->trans_rollback();
				return false;

			} else {
				//return $return_value;
			}
        }
    }











































    public function taskdelete($id) {
		$this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('id', $id);
        $this->db->delete('staff_task');
		//======================Code End==============================
        $this->db->trans_complete(); # Completing transaction
        /*Optional*/
        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
        //return $return_value;
        }
    }

}

?>