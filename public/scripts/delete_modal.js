const openModalButtons = document.querySelectorAll('[data-modal-target]')
const closeModalButton = document.querySelector('#exit-btn')
const overlay = document.getElementById('overlay')

openModalButtons.forEach(button => {
    button.addEventListener('click', () => {
        const modal = document.querySelector(button.dataset.modalTarget)
        const url = button.dataset.url
        openModal(modal, url)
    })
})

closeModalButton.addEventListener('click', () => {
    const modal = closeModalButton.closest('.modal')
    closeModal(modal)
})

overlay.addEventListener('click', () => {
    const modals = document.querySelectorAll('.modal.active')
    modals.forEach(modal => {
        closeModal(modal)
    })
})

/**
 * @param {HTMLElement} modal
 * @param {string} deleteUrl
 */
function openModal(modal, deleteUrl) {
    if (modal === null) return
    modal.classList.add('active')
    overlay.classList.add('active')
    const deleteButton = modal.querySelector('#delete-btn')
    deleteButton.addEventListener('click', () => {
        fetch(deleteUrl, {method: 'DELETE'})
            .then(() => {
                closeModal(modal)
                window.location.href = deleteButton.dataset.link;
            })
    })
}

/**
 * @param {HTMLElement} modal
 */

function closeModal(modal) {
    if (modal === null) return
    modal.classList.remove('active')
    overlay.classList.remove('active')
}