<footer class="footer app-footer mt-auto">
					<div class="container-fluid">
						<div class="footer-content">
							<div>
								<strong>PERKIM Kampar</strong>
								<span>&copy; 2026 Ocu RahMan Dashboard</span>
							</div>
							<div class="footer-meta">
								<span><i class="la la-shield"></i> Sistem Informasi Perumahan & Permukiman</span>
							</div>
						</div>
					</div>
				</footer>
			</div>
		</div>
	</div>

</body>
<script src="<?=base_url('assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js')?>"></script>
<script src="<?=base_url('assets/js/core/popper.min.js')?>"></script>
<script src="<?=base_url('assets/js/core/bootstrap.min.js')?>"></script>
<script src="<?=base_url('assets/js/plugin/chartist/chartist.min.js')?>"></script>
<script src="<?=base_url('assets/js/plugin/chartist/plugin/chartist-plugin-tooltip.min.js')?>"></script>
<script src="<?=base_url('assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js')?>"></script>
<script src="<?=base_url('assets/js/plugin/chart-circle/circles.min.js')?>"></script>
<script src="<?=base_url('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js')?>"></script>
<script src="<?=base_url('assets/js/ready.min.js')?>"></script>

<script src="<?=base_url('assets/datatables/dataTables.bootstrap4.js')?>"></script>
<script src="<?=base_url('assets/datatables/dataTables.js')?>"></script>
<script src="<?=base_url('assets/jquery/jquery.dataTables.min.js')?>"></script>
<script src="<?=base_url('assets/jquery/dataTables.buttons.min.js')?>"></script>
<script src="<?=base_url('assets/jquery/buttons.print.min.js')?>"></script>
<script src="<?=base_url('assets/jquery/buttons.html5.min.js')?>"></script>
<script src="<?=base_url('assets/jquery/buttons.colVis.min.js')?>"></script>
<script src="<?=base_url('assets/jquery/dataTables.bootstrap4.min.js')?>"></script>

<script src="<?=base_url('assets/js/select2.min.js')?>"></script>
<script src="<?=base_url('assets/js/yearpicker.js?v=' . (file_exists(FCPATH . 'assets/js/yearpicker.js') ? filemtime(FCPATH . 'assets/js/yearpicker.js') : time()))?>"></script>

<script>


	$(document).ready(function() {
		// Fungsi untuk tombol Toggler Garis Tiga (Sidebar)
		$('.navbar-toggler').on('click', function() {
			// Cek ukuran layar
			if ($(window).width() < 992) {
				// Jika di HP, buka/tutup menu geser (Slide)
				$('body').toggleClass('sidebar_open');
			} else {
				// Jika di Desktop, susutkan/besarkan menu (Mini Sidebar)
				$('body').toggleClass('sidebar-mini');
			}
		});

		// Fitur topbar toggler (titik tiga) khusus di HP agar menu kanan tidak berantakan
		$('.topbar-toggler').on('click', function() {
			$('.navbar-header').toggleClass('show');
		});
	});
	
	function showError(text) {
        Swal.fire({
            icon: "error",
            text: text,
            confirmButtonColor: "#f97316"
        });
    }

</script>
</html>
