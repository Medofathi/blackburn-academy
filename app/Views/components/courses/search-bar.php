<?php
/**
 * --------------------------------------------------------
 * Blackburn Business Academy
 * Course Search Bar
 * --------------------------------------------------------
 */

defined('BASE_PATH') or exit('No direct script access allowed');
?>

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <form action="<?= BASE_URL ?>/student/my-courses" method="GET">

            <div class="input-group">

                <span class="input-group-text bg-white">

                    <i class="bi bi-search"></i>

                </span>

                <input
                    type="search"
                    name="search"
                    class="form-control border-start-0"
                    placeholder="Search your courses..."
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

                <button
                    class="btn btn-primary"
                    type="submit">

                    Search

                </button>

            </div>

        </form>

    </div>

</div>