<div class="container px-4 px-lg-5 mt-5">
        <div class="reg">
            <div class="col-8 mx-auto">
            <h2>Register</h2>
            <form action="index.php?page=sign-up" method="POST">
                    <div class="mb-3">
                        <div class="mb-3">
                            <label for="name" class="form-label">UserName</label>
                            <input type="text" name="name" id="name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="email">Email</label>
                            <input type="text" name="email" id="email" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="password">password</label>
                            <input type="text" name="password" id="password" class="form-control">
                        </div>
                        <button type="submit" class="btn bt-primary">SignUp</button>
                    </div>
            </form>
            <p class ="text-center mt-3">Already have account? <a href="index.php?page=login">Login here</a>
            </p>
            </div>
        </div>
    </div>