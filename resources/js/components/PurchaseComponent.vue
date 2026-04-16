<template>
  <div class="content">
    <ol class="breadcrumb pull-right">
      <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
      <li class="breadcrumb-item"><a href="javascript:;">NEW Purchase</a></li>
      <li class="breadcrumb-item active">NEW Purchase</li>
    </ol>

    <h1 class="page-header">NEW Purchase</h1>

    <div class="row">
      <div class="col-md-12">
        <div class="panel p-20">
          <h4 class="form-header">
            <span class="icon text-primary"><i class="fa fa-book"></i></span>
            Create Purchase
          </h4>

          <form @submit.prevent="submitForm">
            <!-- Amateur Checkbox -->
             <!-- <div class="form-group">
              <label>
                <input type="checkbox" v-model="form.amateur"> Amateur
              </label>
            </div> -->
 

        <div class="form-group">
            <label class="switch-label">
              <span>Amateur</span>
              <label class="switch">
                <input type="checkbox" v-model="form.amateur">
                <span class="slider round"></span>
              </label>
            </label>
          </div> 

            <!-- Class Dropdown (only for Amateur) -->
            <div class="form-group" v-if="form.amateur">
              <label>Class</label>
              <select v-model="form.class" class="form-control">
                <option disabled value="">Select Class</option>
                <option value="A">Class A</option>
                <option value="B">Class B</option>
                <option value="C">Class C</option>
                <option value="D">Class D</option>
              </select>
            </div>

            <!-- Permit No -->
            <div class="form-group">
              <label>Permit No</label>
              <input type="text" v-model="form.permitno" class="form-control">
            </div>

            <!-- Applicant -->
            <div class="form-group">
              <label>Applicant</label>
              <input type="text" v-model="form.applicant" class="form-control">
            </div>

            <!-- Address -->
            <div class="form-group">
              <label>Address</label>
              <input type="text" v-model="form.address" class="form-control">
            </div>

            <!-- Type of Approval -->
            <div class="form-group" v-if="!form.amateur">
              <label>Type of Approval</label>
              <select v-model="form.type_approval" class="form-control">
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
              <input
                type="number"
                class="form-control"
                v-model.number="form.units"
                @keypress="onlyNumber"
              />

            </div>
            <div class="form-group" v-else>
              <label>Units</label>
              <input type="text" v-model="form.units" class="form-control">
            </div>

            <!-- Frequency Range -->
            <div class="form-group" v-if="!form.amateur">
              <label>Frequency Range</label>
              <select v-model="form.freq_range" class="form-control">
                <option disabled value="">Select Freq Range</option>
                <option v-for="range in purchaseFreqRange" :key="range.freq_range">
                  {{ range.freq_range }}
                </option>
              </select>
            </div>

            <!-- Rated Power -->
            <div class="form-group" v-if="!form.amateur">
              <label>Rated Power</label>
              <input type="text" v-model="form.rated_power" class="form-control">
            </div>

            <!-- Service Area -->
            <div class="form-group" v-if="!form.amateur">
              <label>Service Area</label>
              <textarea v-model="form.service_area" class="form-control"></textarea>
            </div>

            <!-- Proposed Frequency -->
            <div class="form-group" v-if="!form.amateur">
              <label>Proposed Frequency</label>
              <input type="text" v-model="form.freq_proposed" class="form-control">
            </div>

            <!-- Existing Network -->
            <div v-if="!form.amateur">
              <hr><h3>EXISTING NETWORK</h3>
              <div class="form-group">
                <label>Existing Frequency</label>
                <input type="text" v-model="form.existing_freq" class="form-control">
              </div>
              <div class="form-group">
                <input type="checkbox" v-model="form.add_station"> Add Station
                <input type="checkbox" v-model="form.add_eqpt"> Add Equipment
                <input type="checkbox" v-model="form.new_station"> New Station
              </div>
            </div>

            <hr><h3>OR DETAILS</h3>
            <div class="form-group">
              <label>OR No</label>
              <input type="text" v-model="form.orno" class="form-control">
            </div>
            <div class="form-group">
              <label>OR Date</label>
              <input type="date" v-model="form.date_issued" class="form-control">
            </div>
            <div class="form-group">
              <label>Amount</label>
              <input type="text" v-model="form.amount" class="form-control">
            </div>
            <div class="form-group">
              <label>Expiration</label>
              <input type="date" v-model="form.validity" class="form-control">
            </div>
            <div class="form-group">
              <label>Processed By</label>
              <input type="text" v-model="form.processor" class="form-control" readonly>
            </div>

            <div class="form-group">
              <button type="submit" class="btn btn-primary">Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  props: {
    purchaseFreqRange: {
      type: Array,
      default: () => []
    },
    userName: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      form: {
        amateur: false,
        amateur_class: '',
        permitno: '',
        applicant: '',
        address: '',
        type_approval: '',
        amateur_units: '',
        units: '',
        freq_range: '',
        rated_power: '',
        service_area: '',
        freq_proposed: '',
        existing_freq: '',
        add_station: false,
        add_eqpt: false,
        new_station: false,
        orno: '',
        date_issued: '',
        amount: '',
        validity: '',
        processor: this.userName
      }
    }
  },
  methods: {
  
  
  async submitForm() {
    const result = await Swal.fire({
      title: 'Are you sure?',
      text: "Do you want to submit this purchase?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, submit it!',
      cancelButtonText: 'Cancel',
      reverseButtons: true
    });

    if (!result.isConfirmed) {
      Swal.fire({
        title: 'Cancelled',
        text: 'Your purchase was not submitted.',
        icon: 'info',
        confirmButtonText: 'OK'
      });
      return;
    }

    try {
      const response = await axios.post('/purchase', this.form);
      const id = response.data.id;
      Swal.fire({
        title: 'Success!',
        text: 'Purchase has been submitted successfully.',
        icon: 'success',
        confirmButtonText: 'Go to Purchase',
        allowOutsideClick: false,
        allowEscapeKey: false
      }).then(() => {
        window.location.href = `/purchase/${id}/process`; 
      });

    } catch (error) {
      console.error(error);
      Swal.fire({
        title: 'Error!',
        text: 'Something went wrong. Please try again.',
        icon: 'error',
        confirmButtonText: 'OK'
      });
    }
  }
}

}
</script>