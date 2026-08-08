<?php
/**
 * --------------------------------------------------------
 * Course Filters Sidebar
 * --------------------------------------------------------
 */
?>

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">

            Filter Courses

        </h5>

    </div>

    <div class="card-body">

        <form>

            <div class="mb-4">

                <label class="form-label fw-bold">

                    Search

                </label>

                <input
                    type="text"
                    class="form-control"
                    placeholder="Search courses...">

            </div>

            <div class="mb-4">

                <label class="form-label fw-bold">

                    Category

                </label>

                <select class="form-select">

                    <option>All Categories</option>

                    <option>Accounting</option>

                    <option>Marketing</option>

                    <option>Finance</option>

                    <option>Leadership</option>

                    <option>Artificial Intelligence</option>

                </select>

            </div>

            <div class="mb-4">

                <label class="form-label fw-bold">

                    Level

                </label>

                <select class="form-select">

                    <option>All Levels</option>

                    <option>Beginner</option>

                    <option>Intermediate</option>

                    <option>Advanced</option>

                </select>

            </div>

            <div class="mb-4">

                <label class="form-label fw-bold">

                    Price

                </label>

                <select class="form-select">

                    <option>All</option>

                    <option>Free</option>

                    <option>Paid</option>

                </select>

            </div>

            <button class="btn btn-primary w-100">

                Apply Filters

            </button>

        </form>

    </div>

</div>