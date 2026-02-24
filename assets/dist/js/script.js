const flashData = $(".flash-data").data("flashdata");
const flashData1 = $(".flash-dataError").data("flashdatax");

if (flashData) {
	Swal.fire({
		title: "Data ",
		text: "Success " + flashData,
		icon: "success",
	});
}
if (flashData1) {
	Swal.fire({
		title: "Data ",
		text: "Error " + flashData1,
		icon: "error",
	});
}

$(".tombol-delete").on("click", function (e) {
	e.preventDefault();
	const href = $(this).attr("href");

	Swal.fire({
		title: "Are you sure?",
		text: "data will be deleted",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "YES!",
	}).then((result) => {
		if (result.value) {
			document.location.href = href;
		}
	});
});


$(".tombol-resetPWD").on("click", function (e) {
	e.preventDefault();
	const href = $(this).attr("href");

	Swal.fire({
		title: "Are you sure?",
		text: "password will be reset to 123456 ?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "YES!",
	}).then((result) => {
		if (result.value) {
			document.location.href = href;
		}
	});
});


$(".tombol-status").on("click", function (e) {
	e.preventDefault();
	const href = $(this).attr("href");

	Swal.fire({
		title: "Are you sure?",
		text: "status will be change",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "YES!",
	}).then((result) => {
		if (result.value) {
			document.location.href = href;
		}
	});
});

$(".tombol-refresh").on("click", function (e) {
	e.preventDefault();
	const href = $(this).attr("href");

	Swal.fire({
		title: "Are you sure?",
		text: "data will be refresh",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "YES!",
	}).then((result) => {
		if (result.value) {
			document.location.href = href;
		}
	});
});

$(".tombol-ubah").on("click", function (e) {
	e.preventDefault();
	const href = $(this).attr("href");

	Swal.fire({
		title: "Are you sure",
		text: "service will be update ?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "YES!",
	}).then((result) => {
		if (result.value) {
			document.location.href = href;
		}
	});
});

$(".tombol-cancelService").on("click", function (e) {
	e.preventDefault();
	const href = $(this).attr("href");

	Swal.fire({
		title: "Are you sure?",
		text: "service will be cancelled ?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "YES!",
	}).then((result) => {
		if (result.value) {
			document.location.href = href;
		}
	});
});

// tombol-resetDashboard
$(".tombol-resetDashboard").on("click", function (e) {
	e.preventDefault();
	const href = $(this).attr("href");

	Swal.fire({
		title: "Are you sure?",
		text: "Custom setting dashboard will be reset ? default every month",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "YES!",
	}).then((result) => {
		if (result.value) {
			document.location.href = href;
		}
	});
});

var tanpa_rupiah = document.getElementById("tanpa-rupiah");
var tanpa_rupiahA = document.getElementById("tanpa-rupiahA");
var tanpa_rupiahB = document.getElementById("tanpa-rupiahB");
var tanpa_rupiahC = document.getElementById("tanpa-rupiahC");
if (tanpa_rupiah) {
	tanpa_rupiah.addEventListener("keyup", function (e) {
		tanpa_rupiah.value = newformat(this.value);
	});
}
if (tanpa_rupiahA) {
	tanpa_rupiahA.addEventListener("keyup", function (e) {
		tanpa_rupiahA.value = newformat(this.value);
	});
}
if (tanpa_rupiahB) {
	tanpa_rupiahB.addEventListener("keyup", function (e) {
		tanpa_rupiahB.value = newformat(this.value);
	});
}
if (tanpa_rupiahC) {
	tanpa_rupiahC.addEventListener("keyup", function (e) {
		tanpa_rupiahC.value = newformat(this.value);
	});
}

/* Fungsi */
function newformat(value) {
	return value
		.replace(/(?!\.)\D/g, "")
		.replace(/(?<=\..*)\./g, "")
		.replace(/(?<=\.\d\d).*/g, "")
		.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
