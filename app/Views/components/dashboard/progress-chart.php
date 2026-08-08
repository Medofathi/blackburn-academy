<?php
/**
 * --------------------------------------------------------
 * Blackburn Business Academy
 * Progress Chart
 * --------------------------------------------------------
 */

defined('BASE_PATH') or exit('No direct script access allowed');
?>

<div class="card shadow-sm border-0 rounded-4 mb-4">

    <div class="card-header bg-white border-0">

        <div class="d-flex justify-content-between align-items-center">

            <h4 class="fw-bold mb-0">

                <i class="bi bi-graph-up-arrow text-success"></i>

                Learning Progress

            </h4>

            <span class="badge bg-success">

                This Year

            </span>

        </div>

    </div>

    <div class="card-body">

        <canvas id="learningChart" height="110"></canvas>

    </div>

</div>