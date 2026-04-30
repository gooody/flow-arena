<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted, } from 'vue';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'DashboardView'
});


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */

const {setBreadcrumbs} = useBreadcrumb();

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const onVueMounted = async () => {
    setBreadcrumbs('Dashboard');
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)



</script>
<template>
  <div></div>

<!-- TODO: this functionality  -->
  <!-- 
  <main class="ide-main p-4">

    <div class="row g-4">

      <div class="col-md-4">
        <div class="card ide-widget">
          <div class="card-body">
            <h5>Users</h5>
            <h2>1,245</h2>
            <div class="progress mt-2">
              <div class="progress-bar bg-success" style="width: 70%"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card ide-widget">
          <div class="card-body">
            <h5>Revenue</h5>
            <h2>$12,430</h2>
            <span class="badge bg-success">+12%</span>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card ide-widget">
          <div class="card-body">
            <h5>Errors</h5>
            <h2>32</h2>
            <span class="badge bg-danger">Critical</span>
          </div>
        </div>
      </div>

    </div>

    <div class="card mt-4">
      <div class="card-body">
        <h5>Create Project</h5>
        <form class="row g-3">
          <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Project name">
          </div>
          <div class="col-md-6">
            <select class="form-select">
              <option>Priority</option>
              <option>High</option>
              <option>Medium</option>
            </select>
          </div>
          <div class="col-12">
            <button class="btn btn-primary">Create</button>
            <button class="btn btn-outline-danger">Cancel</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card mt-4">
      <div class="card-body">
        <h5>Recent Activity</h5>
        <table class="table">
          <thead>
            <tr>
              <th>User</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>John</td>
              <td><span class="badge bg-success">Active</span></td>
              <td>Today</td>
            </tr>
            <tr>
              <td>Anna</td>
              <td><span class="badge bg-warning">Pending</span></td>
              <td>Yesterday</td>
            </tr>
          </tbody>
        </table>

        <nav>
          <ul class="pagination">
            <li class="page-item"><a class="page-link">1</a></li>
            <li class="page-item"><a class="page-link">2</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </main>
  -->
</template>
<style lang="scss">

</style>
