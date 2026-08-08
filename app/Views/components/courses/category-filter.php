<?php
/**
 * --------------------------------------------------------
 * Blackburn Business Academy
 * Course Filter Bar
 * --------------------------------------------------------
 */

defined('BASE_PATH') or exit('No direct script access allowed');

$current = $_GET['filter'] ?? 'all';
?>

<div class="card border-0 shadow-sm mt-4 mb-4">

    <div class="card-body">

        <div class="row align-items-center">

            <!-- Left -->

            <div class="col-lg-8">

                <div class="btn-group flex-wrap">

                    <a href="?filter=all"
                       class="btn <?= $current=='all' ? 'btn-primary':'btn-outline-primary'; ?>">

                        <i class="bi bi-grid"></i>

                        All Courses

                    </a>

                    <a href="?filter=progress"
                       class="btn <?= $current=='progress' ? 'btn-primary':'btn-outline-primary'; ?>">

                        <i class="bi bi-play-circle"></i>

                        In Progress

                    </a>

                    <a href="?filter=completed"
                       class="btn <?= $current=='completed' ? 'btn-primary':'btn-outline-primary'; ?>">

                        <i class="bi bi-check-circle"></i>

                        Completed

                    </a>

                    <a href="?filter=wishlist"
                       class="btn <?= $current=='wishlist' ? 'btn-primary':'btn-outline-primary'; ?>">

                        <i class="bi bi-heart"></i>

                        Wishlist

                    </a>

                    <a href="?filter=certificates"
                       class="btn <?= $current=='certificates' ? 'btn-primary':'btn-outline-primary'; ?>">

                        <i class="bi bi-award"></i>

                        Certificates

                    </a>

                </div>

            </div>

            <!-- Right -->

            <div class="col-lg-4">

                <div class="row">

                    <div class="col-8">

                        <select class="form-select">

                            <option>Newest</option>

                            <option>Oldest</option>

                            <option>Alphabetical</option>

                            <option>Highest Progress</option>

                            <option>Lowest Progress</option>

                        </select>

                    </div>

                    <div class="col-4 text-end">

                        <div class="btn-group">

                            <button class="btn btn-outline-secondary active">

                                <i class="bi bi-grid-3x3-gap-fill"></i>

                            </button>

                            <button class="btn btn-outline-secondary">

                                <i class="bi bi-list"></i>

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>