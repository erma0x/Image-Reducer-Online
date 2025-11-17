# Image Reducer Online


![alt text](./images/example5.png "example")


## Description 

Image optimization online as a web development tool


### PHP Integration ✅

* **index.php**, which integrates all the working PHP code
* The file includes:

  * Image upload handling
  * Processing with the GD library
  * Resizing and compression
  * Download of the optimized file

## 🚀 How to Use

### Server Requirements

* PHP 7.0 or higher
* GD library enabled
* Write permissions to create the `uploads/` and `reduced/` folders

### Installation

1. Upload all files to your web server
2. Ensure that the server supports PHP
3. Visit `index.php` in your browser

### Automatically Created Folders

* `uploads/` – For original images (temporary)
* `reduced/` – For optimized images

## 🎨 Gradient Customization

If you want to change the gradient colors, edit this line in `style.css`:

```css
background: linear-gradient(135deg, #6dd5ed 0%, #2193b0 50%, #28a745 100%);
```

You can change:

* **135deg** – Gradient angle
* **#6dd5ed** – Starting color (light blue)
* **#2193b0** – Middle color (blue)
* **#28a745** – Final color (green)

## ✨ Features

* 📤 **Drag & Drop Upload** – Drag images directly into the area
* 👁️ **Instant Preview** – See the image before processing
* 🎚️ **Quality Control** – Interactive slider with color indicator
* 📏 **Resizing** – Set custom maximum dimensions
* 💾 **Direct Download** – Download the optimized image with one click

## 🔧 Troubleshooting

**PHP not working?**

* Make sure the file is named `index.php` (not .html)
* Check that the server supports PHP
* Verify that the GD library is enabled: `php -m | grep gd`

**Upload errors?**

* Check folder permissions
* Verify the upload limit in `php.ini`

## 📝 Technical Notes

* Output images are always in JPEG format
* Compression ranges from 0 (lowest quality) to 100 (highest quality)
* Images are resized while preserving aspect ratio
* Folders are cleared on each load to save space