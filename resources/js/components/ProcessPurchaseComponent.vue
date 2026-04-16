<template>
  <div class="panel p-20">
    <h4 class="form-header">
      <span class="icon text-primary"><i class="fa fa-book"></i></span>
      Process Purchase
    </h4>

    <div class="form-group">
      <a :href="`/purchase/${form.purchase_id}/pdf`" 
         target="_blank" class="btn btn-primary btn-sm" v-if="!form.amateur">
       <i class="fa fa-print"> </i> Print Document
      </a>


      <a :href="`/purchase/amateur/${form.purchase_id}/pdf`" 
         target="_blank" class="btn btn-purple btn-sm" v-if="form.amateur">
       <i class="fa fa-print"> </i> Print Document
      </a>

    </div>

    <form @submit.prevent="submitForm">

      <!-- Amateur toggle -->
    <div class="form-group amateur-group">
      <h5>Amateur</h5>
      <label class="switch">
        <input type="checkbox" v-model="form.amateur">
        <span class="slider round"></span>
      </label>
    </div>

      <!-- Amateur Class -->
      <div class="form-group" v-if="form.amateur">
        <label>Class</label>
        <select class="form-control" v-model="form.class">
          <option value="" disabled>Select Class</option>
          <option value="A">Class A</option>
          <option value="B">Class B</option>
          <option value="C">Class C</option>
          <option value="D">Class D</option>
        </select>
      </div>

      <!-- Permit No -->
      <div class="form-group">
        <label>Permit No</label>
        <input class="form-control" v-model="form.permitno">
      </div>

      <!-- Applicant -->
      <div class="form-group">
        <label>Applicant</label>
        <input class="form-control" v-model="form.applicant">
      </div>

      <!-- Address -->
      <div class="form-group">
        <label>Address</label>
        <input class="form-control" v-model="form.address">
      </div>

      <!-- Type Approval -->
      <div class="form-group" v-if="!form.amateur">
        <label>Type of Approval</label>
        <select class="form-control" v-model="form.type_approval">
          <option disabled value="">Select Approval</option>
          <option value="COMMERCIAL">COMMERCIAL</option>
          <option value="WDN">WDN</option>
          <option value="AERONAUTICAL">AERONAUTICAL</option>
          <option value="MARINE">MARINE</option>
          <option value="SRRS">SRRS</option>
        </select>
      </div>

      <!-- Units -->
      <div class="form-group" v-if="form.amateur">
        <label>Units</label>
        <input class="form-control" v-model="form.units">
      </div>

      <div class="form-group" v-else>
        <label>Units</label>
        <input class="form-control" v-model="form.units">
      </div>

      <!-- Frequency Range -->
      <div class="form-group" v-if="!form.amateur">
        <label>Frequency Range</label>
        <input class="form-control" v-model="form.freq_range">
      </div>

      <!-- Rated Power -->
      <div class="form-group" v-if="!form.amateur">
        <label>Rated Power</label>
        <input class="form-control" v-model="form.rated_power">
      </div>

      <!-- Service Area -->
      <div class="form-group" v-if="!form.amateur">
        <label>Service Area</label>
        <textarea class="form-control" v-model="form.service_area"></textarea>
      </div>

      <!-- Proposed Frequency -->
      <div class="form-group" v-if="!form.amateur">
        <label>Proposed Frequency</label>
        <input class="form-control" v-model="form.freq_proposed">
      </div>

      <!-- Existing Network -->

      <div class="form-group" v-if="!form.amateur">
      <hr />
      <h3>EXISTING NETWORK</h3>
        <label>Existing Frequency</label>
        <input class="form-control" v-model="form.existing_freq">
      </div>

      <div class="form-group" v-if="!form.amateur">
        <input type="checkbox" v-model="form.add_station"> Add Station
        <input type="checkbox" v-model="form.add_eqpt"> Add Equipment
        <input type="checkbox" v-model="form.new_station"> New Station
      </div>

      <hr />
      <h3>OR DETAILS</h3>

      <div class="form-group">
        <label>OR No</label>
        <input class="form-control" v-model="form.orno">
      </div>

      <div class="form-group">
        <label>OR Date</label>
        <input type="date" class="form-control" v-model="form.date_issued">
      </div>

      <div class="form-group">
        <label>Amount</label>
        <input class="form-control" v-model="form.amount">
      </div>

      <div class="form-group">
        <label>Expiration</label>
        <input type="date" class="form-control" v-model="form.validity">
      </div>

      <div class="form-group">
        <label>Processed By</label>
        <input class="form-control" v-model="form.processor" readonly>
      </div>

      <button type="submit" class="btn btn-primary">Update</button>
    </form>
  </div>
</template>

<script>
import axios from "axios";

export default {
  props: {
    purchaseData: Object,
    userName: String
  },

  data() {
    return {
      form: {
        purchase_id: this.purchaseData.purchase_id,

        amateur: this.purchaseData.amateur == 1,

        class: this.purchaseData.class,

        units: this.purchaseData.units,

        permitno: this.purchaseData.permitno,
        applicant: this.purchaseData.applicant,
        address: this.purchaseData.address,

        type_approval: this.purchaseData.type_approval,
        // units: this.purchaseData.units,
        freq_range: this.purchaseData.freq_range,
        rated_power: this.purchaseData.rated_power,
        service_area: this.purchaseData.service_area,
        freq_proposed: this.purchaseData.freq_proposed,

        existing_freq: this.purchaseData.existing_freq,
        add_station: this.purchaseData.add_station == 1,
        add_eqpt: this.purchaseData.add_eqpt == 1,
        new_station: this.purchaseData.new_station == 1,

        orno: this.purchaseData.orno,
        date_issued: this.purchaseData.date_issued,
        amount: this.purchaseData.amount,
        validity: this.purchaseData.validity,
        processor: this.userName
      }
    };
  },

    methods: {
    async submitForm() {
      const confirm = await Swal.fire({
        title: "Update Purchase?",
        text: "Do you want to save the changes?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, update"
      });

      if (!confirm.isConfirmed) return;

      axios
        .patch(`/purchase/${this.form.purchase_id}`, this.form)
        .then(() => {
          Swal.fire({
            title: "Success!",
            text: "Purchase updated successfully.",
            icon: "success",
            timer: 2000, // auto close after 2s
            showConfirmButton: false
          });
        })
        .catch(() => {
          Swal.fire("Error", "Something went wrong", "error");
        });
    }
  }
};
</script>