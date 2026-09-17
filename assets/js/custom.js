//xử lý preview 1 hình ảnh 
const inputFeaturedImage = document.getElementById('featured_img');
const previewImage = document.getElementById('previewImage');
if (inputFeaturedImage) {

    inputFeaturedImage.addEventListener('change', function (event) {
        const file = event.target.files[0];
        //Kiểm tra xem người dùng đã chọn file hay chưa
        if (file) {
            const reader = new FileReader();
            //khi file dc đọc thành công
            reader.onload = function (e) {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block';
            }
            //Đọc file dưới dạng chuỗi data url
            reader.readAsDataURL(file);
        } else {
            //Ẩn ảnh nếu không có file nào dc chọn
            previewImage.src = "";
            previewImage.style.display = 'none';
        }
    })
}
//Xử lý preview nhiều hình ảnh
const inputGalleryImg = document.getElementById('gallery_img');
const previewContainer = document.getElementById('previewContainer');

inputGalleryImg.addEventListener('change', function (event) {
    //xóa sách ảnh cũ nếu có
    previewContainer.innerHTML = '';

    const files = event.target.files;

    //Kiểm tra nếu có file dc chọn
    if (files && files.length > 0) {
        //chuyển đổi fileList thành Array để lặp từng file
        Array.from(files).forEach(file => {
            //Kiểm tra định dạng file phải là hình ảnh 
            //'image/jpeg; image/png'
            if (!file.type.startsWith('image/')) return;
            //sử dụng phương pháp URL.createObjectURL
            const imageURL = URL.createObjectURL(file);

            //Tạo thể img mới cho từng hình ảnh 
            const img = document.createElement("img");
            img.src = imageURL;
            img.classList.add('preview-item');

            //Giải phóng bộ nhớ khi tải ảnh xong 
            img.onload = function () {
                URL.revokeObjectURL(imageURL);
            }

            //Thêm thẻ img vào vùng chứa
            previewContainer.appendChild(img);
        })
    }
})