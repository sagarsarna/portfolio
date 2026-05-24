const overlay = document.getElementById("overlay");


const blurEffect = () => {
    overlay.style.display = "block";
}


const hideBlurEffect = () => {
    overlay.style.display = "none";
}


overlay.addEventListener("click", () => {
    try {
        hideModal();
        hideBlurEffect();
    } catch (error) {

    }
})



const hideModal = () => {
    const modal = document.getElementById('modal')
    try {
        modal.style.display = id;
        hideBlurEffect();
    } catch (error) {

    }
}

const showModal = (id) => {
    try {
        modal.style.display = id;
        blurEffect();
    } catch (error) {

    }
}

const toggleModal = (id) => {
    if (modal.style.display == "none") {
        showModal(id);
    }
    else {
        hideModal(id);
    }
}

// ------------------------------------------------------------------------------------------------------------





const tabChange = (cT = 0) => {
    document.getElementById("root").innerHTML = '';
    if (cT < 0 || cT > arr.length - 1) {
        return;
    }

    if (cT == 'all') {
        arr.forEach((element, index) => {
            element.data.forEach((element) => {
                document.getElementById("root").innerHTML += `
            <div class="work-card mix web">
                  <img src=${element.img} class="work-img" alt="">
                   <h3 class="work-title">${element.heading}</h3>
                    <span class="work-button" onclick="toggleModal()">demo
                        <i class='bx bx-right-arrow-alt work-button-icon'></i>
                    </span>
         </div>
             `
            });
        })
    }
    else {
        arr[cT].data.forEach((element, index) => {
            document.getElementById("root").innerHTML += `
        <div class="work-card mix web">
                <img src=${element.img} class="work-img" alt="">
                <h3 class="work-title">${element.heading}</h3>
                <span class="work-button" onclick="toggleModal()">demo
                    <i class='bx bx-right-arrow-alt work-button-icon'></i>
                </span>
                </div>
        `
        });

    }
}

tabChange("all");






