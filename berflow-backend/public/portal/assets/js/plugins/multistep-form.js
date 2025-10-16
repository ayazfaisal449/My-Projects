document.addEventListener("DOMContentLoaded", function () {
    // DOM elements
    const DOMstrings = {
        stepsBtnClass: "multisteps-form__progress-btn",
        stepsBtns: document.querySelectorAll(".multisteps-form__progress-btn"),
        stepsBar: document.querySelector(".multisteps-form__progress"),
        stepsForm: document.querySelector(".multisteps-form__form"),
        stepsFormTextareas: document.querySelectorAll(
            ".multisteps-form__textarea"
        ),
        stepFormPanelClass: "multisteps-form__panel",
        stepFormPanels: document.querySelectorAll(".multisteps-form__panel"),
        stepPrevBtnClass: "js-btn-prev",
        stepNextBtnClass: "js-btn-next",
    };

    // Check if required elements exist before proceeding
    const checkElementExistence = (element, name) => {
        if (!element) {
            console.warn(`${name} not found in the DOM!`);
        }
        return element;
    };

    // Ensure all necessary DOM elements exist
    DOMstrings.stepsBar = checkElementExistence(
        DOMstrings.stepsBar,
        "Steps Bar"
    );
    DOMstrings.stepsForm = checkElementExistence(
        DOMstrings.stepsForm,
        "Steps Form"
    );
    DOMstrings.stepsBtns = checkElementExistence(
        DOMstrings.stepsBtns,
        "Steps Buttons"
    );
    DOMstrings.stepFormPanels = checkElementExistence(
        DOMstrings.stepFormPanels,
        "Step Form Panels"
    );
    DOMstrings.stepsFormTextareas = checkElementExistence(
        DOMstrings.stepsFormTextareas,
        "Steps Form Textareas"
    );

    if (
        !DOMstrings.stepsBar ||
        !DOMstrings.stepsForm ||
        !DOMstrings.stepsBtns ||
        !DOMstrings.stepFormPanels
    ) {
        return; // Exit if required elements are not found
    }

    // Function to remove class from a set of items
    const removeClasses = (elemSet, className) => {
        elemSet.forEach((elem) => {
            elem.classList.remove(className);
        });
    };

    // Function to find exact parent node of the element
    const findParent = (elem, parentClass) => {
        let currentNode = elem;
        while (currentNode && !currentNode.classList.contains(parentClass)) {
            currentNode = currentNode.parentNode;
        }
        return currentNode;
    };

    // Function to get active step button index
    const getActiveStep = (elem) => {
        return Array.from(DOMstrings.stepsBtns).indexOf(elem);
    };

    // Function to set all steps before clicked (and clicked too) to active
    const setActiveStep = (activeStepNum) => {
        removeClasses(DOMstrings.stepsBtns, "js-active");
        DOMstrings.stepsBtns.forEach((elem, index) => {
            if (index <= activeStepNum) {
                elem.classList.add("js-active");
            }
        });
    };

    // Function to get active panel
    const getActivePanel = () => {
        let activePanel;
        DOMstrings.stepFormPanels.forEach((elem) => {
            if (elem.classList.contains("js-active")) {
                activePanel = elem;
            }
        });
        return activePanel;
    };

    // Function to open active panel (and close unactive panels)
    const setActivePanel = (activePanelNum) => {
        removeClasses(DOMstrings.stepFormPanels, "js-active");
        DOMstrings.stepFormPanels.forEach((elem, index) => {
            if (index === activePanelNum) {
                elem.classList.add("js-active");
                setFormHeight(elem);
            }
        });
    };

    // Function to set form height equal to current panel height
    const formHeight = (activePanel) => {
        const activePanelHeight = activePanel.offsetHeight;
        DOMstrings.stepsForm.style.height = `${activePanelHeight}px`;
    };

    const setFormHeight = () => {
        const activePanel = getActivePanel();
        if (activePanel) {
            formHeight(activePanel);
        }
    };

    // Steps Bar Click Function
    if (DOMstrings.stepsBar) {
        DOMstrings.stepsBar.addEventListener("click", (e) => {
            const eventTarget = e.target;

            if (!eventTarget.classList.contains(DOMstrings.stepsBtnClass)) {
                return;
            }

            const activeStep = getActiveStep(eventTarget);
            setActiveStep(activeStep);
            setActivePanel(activeStep);
        });
    }

    // Prev/Next Buttons Click Function
    if (DOMstrings.stepsForm) {
        DOMstrings.stepsForm.addEventListener("click", (e) => {
            const eventTarget = e.target;

            if (
                !(
                    eventTarget.classList.contains(
                        DOMstrings.stepPrevBtnClass
                    ) ||
                    eventTarget.classList.contains(DOMstrings.stepNextBtnClass)
                )
            ) {
                return;
            }

            const activePanel = findParent(
                eventTarget,
                DOMstrings.stepFormPanelClass
            );

            if (!activePanel) return;

            let activePanelNum = Array.from(DOMstrings.stepFormPanels).indexOf(
                activePanel
            );

            if (eventTarget.classList.contains(DOMstrings.stepPrevBtnClass)) {
                activePanelNum--;
            } else {
                activePanelNum++;
            }

            setActiveStep(activePanelNum);
            setActivePanel(activePanelNum);
        });
    }

    // Setting Proper Form Height on Load
    window.addEventListener("load", setFormHeight, false);

    // Setting Proper Form Height on Resize
    window.addEventListener("resize", setFormHeight, false);
});
