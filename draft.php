<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div>
    <button id="show" onclick="show()"style="  position: absolute;
    margin: 325px 0px 0px 1040px;
    padding: 10px;">
        <img src="image/down.png" alt="down.png" style="   width: 20px;
    height: 20px;">
    </button>
    <p style="position: absolute;
    padding: 20px 100px 20px 20px;
    border: 1px solid rgb(0 0 0);
    margin: 300px 0px 0px 450px;">1. An appointment for my child could be booked on the system in what manner?</p>
</div>

<div id="show2" style="display: none">
    <p style="position: absolute; margin: 400px 400px 0px 500px; text-align: justify">
        To book an appointment, log in to your CHABS account,
        then navigate to "Appointments." Select from the available
        date, time, and either the pediatrician or service of your choice.
        Fill in the required information and click "Confirm Booking."
        A confirmation message and appointment summary will be sent to the account.
    </p>
</div>

<script>
    function show() {
        const answer = document.getElementById("show2");
        if (answer.style.display === "none") {
            answer.style.display = "block";
        } else {
            answer.style.display = "none";
        }
    }
</script>

</body>
</html> -->

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Testimonial Slider</title>
  <style>
    body {
      font-family: sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .carousel {
      display: flex;
      align-items: center;
      gap: 50px;
    }

    .arrow {
      font-size: 30px;
      background: white;
      border: none;
      padding: 10px;
      border-radius: 50%;
      cursor: pointer;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .testimonial-container {
      width: 1000px;
      height: 350px;
      overflow: hidden;
      position: relative;
    }

    .testimonial-slider {
      display: flex;
      transition: transform 0.5s ease-in-out;
    }

    .testimonial {
      flex: 0 0 300px;
      padding: 30px;
      height: 140px;
      border-radius: 10px;
      border: 2px solid black;
      margin-right: 20px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* .testimonial:nth-child(even) {
      background: #205781;
    } */

    .testimonial h3 {
      margin-top: 10px;
      font-weight: bold;
    }

    .testimonial p {
      font-size: 14px;
    }
  </style>
</head>

<body>

  <div class="carousel">
    <button class="arrow" onclick="prevSlide()">&#8592;</button>

    <div class="testimonial-container">
      <div class="testimonial-slider" id="slider">

        <div class="testimonial">
          <p>⭐⭐⭐⭐⭐</p>
          <p>"The doctor talked to me on Mommy’s phone and made me laugh! I got better real fast."
          </p>
          <h3>– Samantha, 6 years old</h3>
        </div>

        <div class="testimonial">
          <p>⭐⭐⭐⭐⭐</p>
          <p>"CHABS is cool! I stayed in my room and the doctor talked to me like a friend."
          </p>
          <h3>– Micah, 7 years old
          </h3>
        </div>

        <div class="testimonial">
          <p>⭐⭐⭐⭐☆</p>
          <p>"I showed my doctor my superhero Band-Aid and he said I’m very brave!"
          </p>
          <h3>– Liam, 6 years old
          </h3>
        </div>

        <div class="testimonial">
          <p>⭐⭐⭐⭐⭐
          </p>
          <p>"We had a video call and the pedia doctor made a heart with her hands! I feel better now."
          <h3>– Isla, 4 years old
          </h3>
        </div>

        <div class="testimonial">
          <p>⭐⭐⭐⭐⭐</p>
          <p>"I like my clinic because I can stay in my blanket and still talk to the doctor."
          </p>
          <h3>– Gabriel, 8 years old
          </h3>
        </div>

        <div class="testimonial">
          <p>⭐⭐⭐⭐⭐</p>
          <p>"I saw my doctor on Mommy’s phone and she had a smiley face mask! She helped my itchy skin."
          </p>
          <h3>– Sophie, 6 years old
          </h3>
        </div>

        <div class="testimonial">
          <p>⭐⭐⭐⭐☆
          </p>
          <p>"The clinic online check-up was fast. My cough is gone now and I got to color while waiting!"
          </p>
          <h3>– Nina, 5 years old
          </h3>
        </div>

        <div class="testimonial">
          <p>⭐⭐⭐⭐⭐</p>
          <p>"I didn’t want to go out because it was raining, but the clinic called me on video! So easy."
          </p>
          <h3>– Olivia, 6 years old
          </h3>
        </div>

        <div class="testimonial">
          <p>⭐⭐⭐⭐⭐</p>
          <p>"My tummy hurt and I talked to the doctor using Daddy’s tablet. She was really kind!"
          </p>
          <h3>– Elijah, 7 years old
          </h3>
        </div>

        <div class="testimonial">
          <p>⭐⭐⭐⭐☆
          </p>
          <p>"The CHABS doctor let me bring my stuffed giraffe to the call. She even said hi to it!"
          </p>
          <h3>– Noelle, 5 years old
          </h3>
        </div>

      </div>
    </div>

    <button class="arrow" onclick="nextSlide()">&#8594;</button>
  </div>

  <script>
    // Start at the first testimonial (index 0)
    let currentSlideIndex = 0;

    // Get the container that holds all testimonial cards
    const testimonialSlider = document.getElementById('slider');

    // Count how many testimonial cards are inside the slider
    const totalTestimonials = testimonialSlider.children.length;

    // This function updates the visible slide based on the current index
    function showCurrentSlide() {
      // Move the slider to the left by 320px for each slide
      const slideWidth = 320; // includes 300px width + 20px margin
      const offset = currentSlideIndex * slideWidth;

      // Apply the transform to slide the testimonials
      testimonialSlider.style.transform = `translateX(-${offset}px)`;
    }

    // When right arrow is clicked
    function nextSlide() {
      // Only move to next if not at the last testimonial
      if (currentSlideIndex < totalTestimonials - 1) {
        currentSlideIndex++; // go to next
        showCurrentSlide(); // update view
      }
    }

    // When left arrow is clicked
    function previousSlide() {
      // Only move back if not at the first testimonial
      if (currentSlideIndex > 0) {
        currentSlideIndex--; // go to previous
        showCurrentSlide(); // update view
      }
    }

    // Rename functions in the HTML to match these:
    window.prevSlide = previousSlide;
    window.nextSlide = nextSlide;
  </script>

</body>

</html>