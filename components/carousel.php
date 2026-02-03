<style>
@media screen and (min-width:576px){
  .carousel-inner{
    display: flex;
  }
  .carousel-item{
    display: block;
    margin-right: 0;
    flex: 0 0 calc(100%/3);
  }
}

.carousel-inner{
  padding: 1rem;
}

.carousel-item > .container{
  display: flex;
  justify-content: center;
  margin: 0.5rem;
  height: 60vh;
  width: 25vw;
  transition: all 0.4s ease-in-out;
}

.carousel-item > .container:hover{
  transform: translateY(-5%);
  scale: 1.02;
  box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.3);
}

@media screen and (max-width:575px){
  .carousel-item > .container{
    width: 80vw;
  }
}

.container > img{
  max-height: 100%;
  max-width: 100%;
}

.text{
  background-color: #2A2A28;
  opacity: 70%;
  position: absolute;
  top: 80%;
  padding: 0 0.5rem;
  color: white;
}

</style>

<div class="container-fluid py-5">
  <div id="carouselExampleControls" class="carousel" data-bs-ride="carousel">
    <div class="carousel-inner">
      
      <div class="carousel-item active">
        <div class="container primary-dark rounded-2" role="button" onclick="location.href='indexIn.php?index=9'">
          <img src="additional/2.jpg" class="d-block object-fit-cover" alt="Image 1">
          <div class="text rounded-2">Database</div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="container primary-dark rounded-2" role="button" onclick="location.href='indexIn.php?index=9'">
          <img src="additional/5.jpg" class="d-block object-fit-cover" alt="Image 2">
          <div class="text rounded-2">Backend</div>
        </div>
      </div>
      
      <div class="carousel-item">
        <div class="container primary-dark rounded-2" role="button" onclick="location.href='indexIn.php?index=9'">
          <img src="additional/3.jpg" class="d-block object-fit-cover" alt="Image 3">
          <div class="text rounded-2">Frontend</div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="container primary-dark rounded-2" role="button" onclick="location.href='indexIn.php?index=9'">
          <img src="additional/1.jpg" class="d-block object-fit-cover" alt="Image 4">
          <div class="text rounded-2">API</div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="container primary-dark rounded-2" role="button" onclick="location.href='indexIn.php?index=9'">
          <img src="additional/4.jpg" class="d-block object-fit-cover" alt="Image 4">
          <div class="text rounded-2">Data Analytics</div>
        </div>
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
      <span class="carousel-control-prev-icon rounded-2 bg-dark border" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
      <span class="carousel-control-next-icon rounded-2 bg-dark border" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>