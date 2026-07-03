<form action="<?= BASE_URL ?>/search.php" method="GET">

    <div class="search-box">

        <div class="row g-2">

            <div class="col-md-5">

                <input
                    type="text"
                    name="keyword"
                    class="form-control form-control-lg"
                    placeholder="What are you looking for?">

            </div>

            <div class="col-md-4">

                <input
                    type="text"
                    name="location"
                    class="form-control form-control-lg"
                    placeholder="Town or Estate">

            </div>

            <div class="col-md-3 d-grid">

                <button class="btn btn-primary btn-lg">

                    <i class="fa fa-search"></i>

                    Search

                </button>

            </div>

        </div>

    </div>

</form>