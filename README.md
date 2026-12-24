# Gagan C Shetty — Portfolio and Registration Website

A simple responsive multi-page website built for the two programming assignments.

## Pages
- `index.php` — Home page with the supplied profile photo and a short introduction.
- `resume.php` — Resume details transcribed from the supplied resume PDF, with a link to the original PDF.
- `biodata.php` — Bio-data page using supplied personal, academic and professional information.
- `registration.php` — Online registration form.
- `submit.php` — PHP server-side validation and formatted display of submitted information.

## Technologies
HTML5, CSS3, JavaScript, jQuery and PHP.

## Run locally
Install PHP 8.3 or later, open a terminal in this folder and run:
```bash
php -S localhost:8000
```
Then visit `http://localhost:8000`.

## Deploy on Render
1. Upload the contents of this folder (including `Dockerfile`) to the root of a GitHub repository.
2. In Render, create a new **Web Service** and connect the repository.
3. Select **Docker** as the runtime.
4. Set Root Directory to blank if the Dockerfile is at repository root.
5. Set Dockerfile Path to `./Dockerfile` and Docker Build Context Directory to `.`.
6. Deploy. Render will provide a public `onrender.com` URL.

If you put the project inside a repository subfolder named `studentportfolio`, set Render Root Directory to `studentportfolio` instead.

## Form behaviour and data
The registration form validates in the browser and again in PHP. On successful submission, the entered details are formatted and displayed in the browser. This assignment demo does not permanently save submissions to a database or send email.

## Personal information
The resume and bio-data use information from the supplied resume PDF. The user also specified that they are a third-year engineering student. Other personal particulars not supplied (for example, date of birth, home address and family details) are not invented.
