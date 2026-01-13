<script>
	document.addEventListener('DOMContentLoaded', function () 
	{
    const form = document.getElementById('formLogin');
    const username = document.getElementById('username');
    const password = document.getElementById('password');

    form.addEventListener('submit', function (e) {
        // Trim untuk hilangkan spasi depan/belakang
        const userVal = username.value.trim();
        const passVal = password.value.trim();

        if (userVal === '' && passVal === '') {
            e.preventDefault();



						Swal.fire({
						    icon: 'error',
						    title: 'Oops...',
						    text: 'Username dan Password harus diisi!',
						    confirmButtonColor: '#e63946'
						});




            // Swal.fire({
            //     icon: 'warning',
            //     title: 'Oops, Telah Terjadi Kesalahan...',
            //     text: 'Username dan Password tidak boleh kosong!'
            // });
        } else if (userVal === '') {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Oops, Telah Terjadi Kesalahan...',
                text: 'Username tidak boleh kosong!'
            });
        } else if (passVal === '') {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Oops, Telah Terjadi Kesalahan...',
                text: 'Password tidak boleh kosong!'
            });
        }
    });
	});
</script>

<?php if ($this->session->flashdata('error_login')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Login Gagal',
    text: '<?php echo $this->session->flashdata('error_login'); ?>'
});
</script>
<?php endif; ?>