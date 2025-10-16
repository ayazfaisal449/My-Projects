// <!--Validation Scripts-->

     $(document).ready(function() {

         //step 1 validation

         const beneficiaryNameInput = $('.BeneficiaryName');
         const otherInputFields = $('.BeneficiaryDisable');

         function toggleBeneficiaryInputFields() {

             if (beneficiaryNameInput.val().trim() !== "") {

                 otherInputFields.prop('disabled', false);;
             } else {

                 otherInputFields.prop('disabled', true);
                 $('.BeneficiaryDisable').val('');

                 /*         otherInputFields.on('click', function() {
                          $('.errorMessage').removeClass("d-none");
                 });*/

             }
         }
         beneficiaryNameInput.on('input', toggleBeneficiaryInputFields);

         toggleBeneficiaryInputFields();

         //Descendant

         const DescendantbeneficiaryNameInput = $('.DescendantBeneficiaryName');
         const DescendantotherInputFields = $('.DescendantBeneficiaryDisable');

         function toggleDescendantBeneficiaryInputFields() {

             if (DescendantbeneficiaryNameInput.val().trim() !== "") {

                 DescendantotherInputFields.prop('disabled', false);;
             } else {

                 DescendantotherInputFields.prop('disabled', true);
                 $('.DescendantBeneficiaryDisable').val('');

                 /*         DescendantotherInputFields.on('click', function() {
                          $('.errorMessage').removeClass("d-none");
                 });*/

             }
         }
         DescendantbeneficiaryNameInput.on('input', toggleDescendantBeneficiaryInputFields);

         toggleDescendantBeneficiaryInputFields();
         //Step 2 Validation

         // RealEsatet
         const realestateAddressInput = $('.realestateAddress');
         const realestateOtherInput = $('.realestateDisable');

         function toggleRealestateInputFields() {

             if (realestateAddressInput.val().trim() !== "") {

                 realestateOtherInput.prop('disabled', false);;
             } else {

                 realestateOtherInput.prop('disabled', true);
                 $('.realestateDisable').val('');

             }
         }
         realestateAddressInput.on('input', toggleRealestateInputFields);

         toggleRealestateInputFields();
         // business Assets
         const businessNameInput = $('.businessName');
         const businessNameOtherInput = $('.businessNameValidation');

         function toggleBusinessNameInputFields() {

             if (businessNameInput.val().trim() !== "") {

                 businessNameOtherInput.prop('disabled', false);;
             } else {

                 businessNameOtherInput.prop('disabled', true);
                 $('.businessNameValidation').val('');

             }
         }
         businessNameInput.on('input', toggleBusinessNameInputFields);

         toggleBusinessNameInputFields();

         // Life Insurance

         const insuranceCompanyInput = $('.insuranceCompanyName');
         const insuranceCompanyOtherInput = $('.insuranceCompanyDisable');

         function toggleInsuranceCompanyFields() {

             if (insuranceCompanyInput.val().trim() !== "") {

                 insuranceCompanyOtherInput.prop('disabled', false);;
             } else {

                 insuranceCompanyOtherInput.prop('disabled', true);
                 $('.insuranceCompanyDisable').val('');

             }
         }
         insuranceCompanyInput.on('input', toggleInsuranceCompanyFields);

         toggleInsuranceCompanyFields();

         // Financial Assets
         const financialInstituteInput = $('.financialInstitute');
         const financialInstituteOther = $('.financialInstituteDisable');

         function toggleFinancialInstituteFields() {

             if (financialInstituteInput.val().trim() !== "") {

                 financialInstituteOther.prop('disabled', false);;
             } else {

                 financialInstituteOther.prop('disabled', true);
                 $('.financialInstituteDisable').val('');

             }
         }
         financialInstituteInput.on('input', toggleFinancialInstituteFields);

         toggleFinancialInstituteFields();
          //Step 3 Validation
//Mortgages
    const mortgagesLenderInput = $('.mortgagesLender');
    const mortgagesOtherInput = $('.mortgagesLenderDisable');

    function toggleMortgagesInputFields() {

        if (mortgagesLenderInput.val().trim() !== "") {

            mortgagesOtherInput.prop('disabled', false);;
        } else {

            mortgagesOtherInput.prop('disabled', true);
            $('.mortgagesLenderDisable').val('');

        }
    }
    mortgagesLenderInput.on('input', toggleMortgagesInputFields);

    toggleMortgagesInputFields();
    //Student Loans
    const studentLenderInput = $('.studentLender');
    const studentOtherInput = $('.StudentLenderDisable');

    function toggleStudentInputFields() {

        if (studentLenderInput.val().trim() !== "") {

            studentOtherInput.prop('disabled', false);;
        } else {

            studentOtherInput.prop('disabled', true);
            $('.StudentLenderDisable').val('');

        }
    }
    studentLenderInput.on('input', toggleStudentInputFields);

    toggleStudentInputFields();

     //vehicle Loans
     const vehicleLenderInput = $('.vehicleLoansLender');
     const vehicleOtherInput = $('.vehicleLoansDisable');

     function toggleVehicleInputFields() {

         if (vehicleLenderInput.val().trim() !== "") {

             vehicleOtherInput.prop('disabled', false);;
         } else {

             vehicleOtherInput.prop('disabled', true);
             $('.vehicleLoansDisable').val('');

         }
     }
     vehicleLenderInput.on('input', toggleVehicleInputFields);

     toggleVehicleInputFields();
     //personal Loans
     const personalLenderInput = $('.personalLoansLender');
     const personalOtherInput = $('.personalLoansDisable');

     function togglePersonalInputFields() {

         if (personalLenderInput.val().trim() !== "") {

             personalOtherInput.prop('disabled', false);;
         } else {

             personalOtherInput.prop('disabled', true);
             $('.personalLoansDisable').val('');

         }
     }
     personalLenderInput.on('input', togglePersonalInputFields);

     togglePersonalInputFields();

     //credit Cards
     const creditCardsLenderInput = $('.creditCardsLender');
     const creditCardsOtherInput = $('.creditCardsDisable');

     function toggleCreditCardsInputFields() {

         if (creditCardsLenderInput.val().trim() !== "") {

             creditCardsOtherInput.prop('disabled', false);;
         } else {

             creditCardsOtherInput.prop('disabled', true);
             $('.creditCardsDisable').val('');

         }
     }
     creditCardsLenderInput.on('input', toggleCreditCardsInputFields);

     toggleCreditCardsInputFields();
     //Other Liabilities
     const otherLiabilitiesLenderInput = $('.otherLiabilitiesLender');
     const otherLiabilitiesOtherInput = $('.otherLiabilitiesDisable');

     function toggleOtherLiabilitiesInputFields() {

         if (otherLiabilitiesLenderInput.val().trim() !== "") {

             otherLiabilitiesOtherInput.prop('disabled', false);;
         } else {

             otherLiabilitiesOtherInput.prop('disabled', true);
             $('.otherLiabilitiesDisable').val('');

         }
     }
     otherLiabilitiesLenderInput.on('input', toggleOtherLiabilitiesInputFields);

     toggleOtherLiabilitiesInputFields();


         //Step 4 Validation

 // Who Get RealEsatet
 const whogetRealEstateInput = $('.whogetRealEstateValidation');
const whogetRealEstateOther = $('.whogetRealEstateDisable');

function toggleWhogetRealEstateFields() {
    // Check if whogetRealEstateInput is defined and not null
    if (whogetRealEstateInput && whogetRealEstateInput.val() && whogetRealEstateInput.val().trim() !== "") {
        whogetRealEstateOther.prop('disabled', false);
    } else {
        whogetRealEstateOther.prop('disabled', true);
        whogetRealEstateOther.val('');
    }
}

// Use the 'change' event for select fields
whogetRealEstateInput.on('change', toggleWhogetRealEstateFields);

// Trigger the function on page load
toggleWhogetRealEstateFields();

     //  Who Get business Assets
const whogetBusinessInput = $('.whogetBusinessValidation');
const whogetBusinessOther = $('.whogetBusinessDisable');

function toggleWhogetBusinessFields() {
    // Check if whogetRealEstateInput is defined and not null
    if (whogetBusinessInput && whogetBusinessInput.val() && whogetBusinessInput.val().trim() !== "") {
        whogetBusinessOther.prop('disabled', false);
    } else {
        whogetBusinessOther.prop('disabled', true);
        whogetBusinessOther.val('');
    }
}

// Use the 'change' event for select fields
whogetBusinessInput.on('change', toggleWhogetBusinessFields);

// Trigger the function on page load
toggleWhogetBusinessFields();

     //  Who Get Life Insurance

const whogetInsuranceInput = $('.whogetInsuranceValidation');
const WhogetInsuranceOther = $('.whogetInsuranceDisable');

function toggleWhogetInsuranceFields() {
    // Check if whogetRealEstateInput is defined and not null
    if (whogetInsuranceInput && whogetInsuranceInput.val() && whogetInsuranceInput.val().trim() !== "") {
        WhogetInsuranceOther.prop('disabled', false);
    } else {
        WhogetInsuranceOther.prop('disabled', true);
        WhogetInsuranceOther.val('');
    }
}

// Use the 'change' event for select fields
whogetInsuranceInput.on('change', toggleWhogetInsuranceFields);

// Trigger the function on page load
toggleWhogetInsuranceFields();

     //  Who Get Financial Assets
     const whogetFinancialInput = $('.whogetFinancialInstitute');
const whogetFinancialOther = $('.whogetFinancialDisable');

function togglewhogetFinancialFields() {
    // Check if whogetRealEstateInput is defined and not null
    if (whogetFinancialInput && whogetFinancialInput.val() && whogetFinancialInput.val().trim() !== "") {
        whogetFinancialOther.prop('disabled', false);
    } else {
        whogetFinancialOther.prop('disabled', true);
        whogetFinancialOther.val('');
    }
}

// Use the 'change' event for select fields
whogetFinancialInput.on('change', togglewhogetFinancialFields);

// Trigger the function on page load
togglewhogetFinancialFields();
         //  Who Get Auto Mobiles

         const whogetAutoMobilesInput = $('.whogetAutoMobilesValidation');
         const whogetAutoMobilesOther = $('.whogetAutoMobilesDisable');

         function toggleWhogetAutoMobilesFields() {

             if (whogetAutoMobilesInput.val().trim() !== "") {

                 whogetAutoMobilesOther.prop('disabled', false);;
             } else {

                 whogetAutoMobilesOther.prop('disabled', true);
                 $('.insuranceCompanyDisable').val('');

             }
         }
         whogetAutoMobilesInput.on('input', toggleWhogetAutoMobilesFields);

         toggleWhogetAutoMobilesFields();

         //  Who Get House Hold Assets
         const whogetFurnitureInput = $('.whogetFurnitureValidation');
         const whogetFurnitureOther = $('.whogetFurnitureDisable');

         function toggleWhogetFurnitureFields() {

             if (whogetFurnitureInput.val().trim() !== "") {

                 whogetFurnitureOther.prop('disabled', false);;
             } else {

                 whogetFurnitureOther.prop('disabled', true);
                 $('.whogetFurnitureDisable').val('');

             }
         }
         whogetFurnitureInput.on('input', toggleWhogetFurnitureFields);

         toggleWhogetFurnitureFields();

         //step 5
         //Trustee name1
         const trusteeName1Input = $('.trusteeName1');
         const trusteeDisable1Other = $('.trusteeDisable1');

         function toggletrusteeName1Fields() {

             if (trusteeName1Input.val().trim() !== "") {

                 trusteeDisable1Other.prop('disabled', false);;
             } else {

                 trusteeDisable1Other.prop('disabled', true);
                 $('.trusteeDisable1').val('');

             }
         }
         trusteeName1Input.on('input', toggletrusteeName1Fields);

         toggletrusteeName1Fields();
         //Trustee name2
         const trusteeName2Input = $('.trusteeName2');
         const trusteeDisable2Other = $('.trusteeDisable2');

         function toggletrusteeName2Fields() {

             if (trusteeName2Input.val().trim() !== "") {

                 trusteeDisable2Other.prop('disabled', false);;
             } else {

                 trusteeDisable2Other.prop('disabled', true);
                 $('.trusteeDisable2').val('');

             }
         }
         trusteeName2Input.on('input', toggletrusteeName2Fields);

         toggletrusteeName2Fields();
         //Trustee name3
         const trusteeName3Input = $('.trusteeName3');
         const trusteeDisable3Other = $('.trusteeDisable3');

         function toggletrusteeName3Fields() {

             if (trusteeName3Input.val().trim() !== "") {

                 trusteeDisable3Other.prop('disabled', false);;
             } else {

                 trusteeDisable3Other.prop('disabled', true);
                 $('.trusteeDisable3').val('');

             }
         }
         trusteeName3Input.on('input', toggletrusteeName3Fields);

         toggletrusteeName3Fields();
         //Trustee name4
         const trusteeName4Input = $('.trusteeName4');
         const trusteeDisable4Other = $('.trusteeDisable4');

         function toggletrusteeName4Fields() {

             if (trusteeName4Input.val().trim() !== "") {

                 trusteeDisable4Other.prop('disabled', false);;
             } else {

                 trusteeDisable4Other.prop('disabled', true);
                 $('.trusteeDisable4').val('');

             }
         }
         trusteeName4Input.on('input', toggletrusteeName4Fields);

         toggletrusteeName4Fields();

         //executor name1
         const executorName1Input = $('.executorName1');
         const executorDisable1Other = $('.executorDisable1');

         function toggleexecutorName1Fields() {

             if (executorName1Input.val().trim() !== "") {

                 executorDisable1Other.prop('disabled', false);;
             } else {

                 executorDisable1Other.prop('disabled', true);
                 $('.executorDisable1').val('');

             }
         }
         executorName1Input.on('input', toggleexecutorName1Fields);

         toggleexecutorName1Fields();
         //executor name2
         const executorName2Input = $('.executorName2');
         const executorDisable2Other = $('.executorDisable2');

         function toggleexecutorName2Fields() {

             if (executorName2Input.val().trim() !== "") {

                 executorDisable2Other.prop('disabled', false);;
             } else {

                 executorDisable2Other.prop('disabled', true);
                 $('.executorDisable2').val('');

             }
         }
         executorName2Input.on('input', toggleexecutorName2Fields);

         toggleexecutorName2Fields();
         //executor name3
         const executorName3Input = $('.executorName3');
         const executorDisable3Other = $('.executorDisable3');

         function toggleexecutorName3Fields() {

             if (executorName3Input.val().trim() !== "") {

                 executorDisable3Other.prop('disabled', false);;
             } else {

                 executorDisable3Other.prop('disabled', true);
                 $('.executorDisable3').val('');

             }
         }
         executorName3Input.on('input', toggleexecutorName3Fields);

         toggleexecutorName3Fields();
         //executor name4
         const executorName4Input = $('.executorName4');
         const executorDisable4Other = $('.executorDisable4');

         function toggleexecutorName4Fields() {

             if (executorName4Input.val().trim() !== "") {

                 executorDisable4Other.prop('disabled', false);;
             } else {

                 executorDisable4Other.prop('disabled', true);
                 $('.executorDisable4').val('');

             }
         }
         executorName4Input.on('input', toggleexecutorName4Fields);

         toggleexecutorName4Fields();

               //executor2 name1
               const executor2Name1Input = $('.executor2Name1');
               const executor2Disable1Other = $('.executor2Disable1');

               function toggleexecutor2Name1Fields() {

                   if (executor2Name1Input.val().trim() !== "") {

                       executor2Disable1Other.prop('disabled', false);;
                   } else {

                       executor2Disable1Other.prop('disabled', true);
                       $('.executor2Disable1').val('');

                   }
               }
               executor2Name1Input.on('input', toggleexecutor2Name1Fields);

               toggleexecutor2Name1Fields();
               //executor2 name2
               const executor2Name2Input = $('.executor2Name2');
               const executor2Disable2Other = $('.executor2Disable2');

               function toggleexecutor2Name2Fields() {

                   if (executor2Name2Input.val().trim() !== "") {

                       executor2Disable2Other.prop('disabled', false);;
                   } else {

                       executor2Disable2Other.prop('disabled', true);
                       $('.executor2Disable2').val('');

                   }
               }
               executor2Name2Input.on('input', toggleexecutor2Name2Fields);

               toggleexecutor2Name2Fields();
               //executor2 name3
               const executor2Name3Input = $('.executor2Name3');
               const executor2Disable3Other = $('.executor2Disable3');

               function toggleexecutor2Name3Fields() {

                   if (executor2Name3Input.val().trim() !== "") {

                       executor2Disable3Other.prop('disabled', false);;
                   } else {

                       executor2Disable3Other.prop('disabled', true);
                       $('.executor2Disable3').val('');

                   }
               }
               executor2Name3Input.on('input', toggleexecutor2Name3Fields);

               toggleexecutor2Name3Fields();
               //executor2 name4
               const executor2Name4Input = $('.executor2Name4');
               const executor2Disable4Other = $('.executor2Disable4');

               function toggleexecutor2Name4Fields() {

                   if (executor2Name4Input.val().trim() !== "") {

                       executor2Disable4Other.prop('disabled', false);;
                   } else {

                       executor2Disable4Other.prop('disabled', true);
                       $('.executor2Disable4').val('');

                   }
               }
               executor2Name4Input.on('input', toggleexecutor2Name4Fields);

               toggleexecutor2Name4Fields();


         //guardian name1
         const guardianName1Input = $('.guardianName1');
         const guardianDisable1Other = $('.guardianDisable1');

         function toggleguardianName1Fields() {

             if (guardianName1Input.val().trim() !== "") {

                 guardianDisable1Other.prop('disabled', false);;
             } else {

                 guardianDisable1Other.prop('disabled', true);
                 $('.guardianDisable1').val('');

             }
         }
         guardianName1Input.on('input', toggleguardianName1Fields);

         toggleguardianName1Fields();
         //guardian name2
         const guardianName2Input = $('.guardianName2');
         const guardianDisable2Other = $('.guardianDisable2');

         function toggleguardianName2Fields() {

             if (guardianName2Input.val().trim() !== "") {

                 guardianDisable2Other.prop('disabled', false);;
             } else {

                 guardianDisable2Other.prop('disabled', true);
                 $('.guardianDisable2').val('');

             }
         }
         guardianName2Input.on('input', toggleguardianName2Fields);

         toggleguardianName2Fields();
         //guardian name3
         const guardianName3Input = $('.guardianName3');
         const guardianDisable3Other = $('.guardianDisable3');

         function toggleguardianName3Fields() {

             if (guardianName3Input.val().trim() !== "") {

                 guardianDisable3Other.prop('disabled', false);;
             } else {

                 guardianDisable3Other.prop('disabled', true);
                 $('.guardianDisable3').val('');

             }
         }
         guardianName3Input.on('input', toggleguardianName3Fields);

         toggleguardianName3Fields();
         //guardian name4
         const guardianName4Input = $('.guardianName4');
         const guardianDisable4Other = $('.guardianDisable4');

         function toggleguardianName4Fields() {

             if (guardianName4Input.val().trim() !== "") {

                 guardianDisable4Other.prop('disabled', false);;
             } else {

                 guardianDisable4Other.prop('disabled', true);
                 $('.guardianDisable4').val('');

             }
         }
         guardianName4Input.on('input', toggleguardianName4Fields);

         toggleguardianName4Fields();

         //healthcare name1
         const healthcareName1Input = $('.healthcareName1');
         const healthcareDisable1Other = $('.healthcareDisable1');

         function togglehealthcareName1Fields() {

             if (healthcareName1Input.val().trim() !== "") {

                 healthcareDisable1Other.prop('disabled', false);;
             } else {

                 healthcareDisable1Other.prop('disabled', true);
                 $('.healthcareDisable1').val('');

             }
         }
         healthcareName1Input.on('input', togglehealthcareName1Fields);

         togglehealthcareName1Fields();
         //healthcare name2
         const healthcareName2Input = $('.healthcareName2');
         const healthcareDisable2Other = $('.healthcareDisable2');

         function togglehealthcareName2Fields() {

             if (healthcareName2Input.val().trim() !== "") {

                 healthcareDisable2Other.prop('disabled', false);;
             } else {

                 healthcareDisable2Other.prop('disabled', true);
                 $('.healthcareDisable2').val('');

             }
         }
         healthcareName2Input.on('input', togglehealthcareName2Fields);

         togglehealthcareName2Fields();
         //healthcare name3
         const healthcareName3Input = $('.healthcareName3');
         const healthcareDisable3Other = $('.healthcareDisable3');

         function togglehealthcareName3Fields() {

             if (healthcareName3Input.val().trim() !== "") {

                 healthcareDisable3Other.prop('disabled', false);;
             } else {

                 healthcareDisable3Other.prop('disabled', true);
                 $('.healthcareDisable3').val('');

             }
         }
         healthcareName3Input.on('input', togglehealthcareName3Fields);

         togglehealthcareName3Fields();
         //healthcare name4
         const healthcareName4Input = $('.healthcareName4');
         const healthcareDisable4Other = $('.healthcareDisable4');

         function togglehealthcareName4Fields() {

             if (healthcareName4Input.val().trim() !== "") {

                 healthcareDisable4Other.prop('disabled', false);;
             } else {

                 healthcareDisable4Other.prop('disabled', true);
                 $('.healthcareDisable4').val('');

             }
         }
         healthcareName4Input.on('input', togglehealthcareName4Fields);

         togglehealthcareName4Fields();

         //healthcare2 name1
         const healthcare2Name1Input = $('.healthcare2Name1');
         const healthcare2Disable1Other = $('.healthcare2Disable1');

         function togglehealthcare2Name1Fields() {

             if (healthcare2Name1Input.val().trim() !== "") {

                 healthcare2Disable1Other.prop('disabled', false);;
             } else {

                 healthcare2Disable1Other.prop('disabled', true);
                 $('.healthcare2Disable1').val('');

             }
         }
         healthcare2Name1Input.on('input', togglehealthcare2Name1Fields);

         togglehealthcare2Name1Fields();
         //healthcare2 name2
         const healthcare2Name2Input = $('.healthcare2Name2');
         const healthcare2Disable2Other = $('.healthcare2Disable2');

         function togglehealthcare2Name2Fields() {

             if (healthcare2Name2Input.val().trim() !== "") {

                 healthcare2Disable2Other.prop('disabled', false);;
             } else {

                 healthcare2Disable2Other.prop('disabled', true);
                 $('.healthcare2Disable2').val('');

             }
         }
         healthcare2Name2Input.on('input', togglehealthcare2Name2Fields);

         togglehealthcare2Name2Fields();
         //healthcare2 name3
         const healthcare2Name3Input = $('.healthcare2Name3');
         const healthcare2Disable3Other = $('.healthcare2Disable3');

         function togglehealthcare2Name3Fields() {

             if (healthcare2Name3Input.val().trim() !== "") {

                 healthcare2Disable3Other.prop('disabled', false);;
             } else {

                 healthcare2Disable3Other.prop('disabled', true);
                 $('.healthcare2Disable3').val('');

             }
         }
         healthcare2Name3Input.on('input', togglehealthcare2Name3Fields);

         togglehealthcare2Name3Fields();
         //healthcare2 name4
         const healthcare2Name4Input = $('.healthcare2Name4');
         const healthcare2Disable4Other = $('.healthcare2Disable4');

         function togglehealthcare2Name4Fields() {

             if (healthcare2Name4Input.val().trim() !== "") {

                 healthcare2Disable4Other.prop('disabled', false);;
             } else {

                 healthcare2Disable4Other.prop('disabled', true);
                 $('.healthcare2Disable4').val('');

             }
         }
         healthcare2Name4Input.on('input', togglehealthcare2Name4Fields);

         togglehealthcare2Name4Fields();

         //financial name1
         const financialName1Input = $('.financialName1');
         const financialDisable1Other = $('.financialDisable1');

         function togglefinancialName1Fields() {

             if (financialName1Input.val().trim() !== "") {

                 financialDisable1Other.prop('disabled', false);;
             } else {

                 financialDisable1Other.prop('disabled', true);
                 $('.financialDisable1').val('');

             }
         }
         financialName1Input.on('input', togglefinancialName1Fields);

         togglefinancialName1Fields();
         //financial name2
         const financialName2Input = $('.financialName2');
         const financialDisable2Other = $('.financialDisable2');

         function togglefinancialName2Fields() {

             if (financialName2Input.val().trim() !== "") {

                 financialDisable2Other.prop('disabled', false);;
             } else {

                 financialDisable2Other.prop('disabled', true);
                 $('.financialDisable2').val('');

             }
         }
         financialName2Input.on('input', togglefinancialName2Fields);

         togglefinancialName2Fields();
         //financial name3
         const financialName3Input = $('.financialName3');
         const financialDisable3Other = $('.financialDisable3');

         function togglefinancialName3Fields() {

             if (financialName3Input.val().trim() !== "") {

                 financialDisable3Other.prop('disabled', false);;
             } else {

                 financialDisable3Other.prop('disabled', true);
                 $('.financialDisable3').val('');

             }
         }
         financialName3Input.on('input', togglefinancialName3Fields);

         togglefinancialName3Fields();
         //financial name4
         const financialName4Input = $('.financialName4');
         const financialDisable4Other = $('.financialDisable4');

         function togglefinancialName4Fields() {

             if (financialName4Input.val().trim() !== "") {

                 financialDisable4Other.prop('disabled', false);;
             } else {

                 financialDisable4Other.prop('disabled', true);
                 $('.financialDisable4').val('');

             }
         }
         financialName4Input.on('input', togglefinancialName4Fields);

         togglefinancialName4Fields();

         //financial2 name1
         const financial2Name1Input = $('.financial2Name1');
         const financial2Disable1Other = $('.financial2Disable1');

         function togglefinancial2Name1Fields() {

             if (financial2Name1Input.val().trim() !== "") {

                 financial2Disable1Other.prop('disabled', false);;
             } else {

                 financial2Disable1Other.prop('disabled', true);
                 $('.financial2Disable1').val('');

             }
         }
         financial2Name1Input.on('input', togglefinancial2Name1Fields);

         togglefinancial2Name1Fields();
         //financial2 name2
         const financial2Name2Input = $('.financial2Name2');
         const financial2Disable2Other = $('.financial2Disable2');

         function togglefinancial2Name2Fields() {

             if (financial2Name2Input.val().trim() !== "") {

                 financial2Disable2Other.prop('disabled', false);;
             } else {

                 financial2Disable2Other.prop('disabled', true);
                 $('.financial2Disable2').val('');

             }
         }
         financial2Name2Input.on('input', togglefinancial2Name2Fields);

         togglefinancial2Name2Fields();
         //financial2 name3
         const financial2Name3Input = $('.financial2Name3');
         const financial2Disable3Other = $('.financial2Disable3');

         function togglefinancial2Name3Fields() {

             if (financial2Name3Input.val().trim() !== "") {

                 financial2Disable3Other.prop('disabled', false);;
             } else {

                 financial2Disable3Other.prop('disabled', true);
                 $('.financial2Disable3').val('');

             }
         }
         financial2Name3Input.on('input', togglefinancial2Name3Fields);

         togglefinancial2Name3Fields();
         //financial2 name4
         const financial2Name4Input = $('.financial2Name4');
         const financial2Disable4Other = $('.financial2Disable4');

         function togglefinancial2Name4Fields() {

             if (financial2Name4Input.val().trim() !== "") {

                 financial2Disable4Other.prop('disabled', false);;
             } else {

                 financial2Disable4Other.prop('disabled', true);
                 $('.financial2Disable4').val('');

             }
         }
         financial2Name4Input.on('input', togglefinancial2Name4Fields);

         togglefinancial2Name4Fields();
     });




 //  <!----------------Delete banificiary------------>
         $(document).ready(function () {
             $(document).on('click', '.removequestion', function () {
                 let id = $(this).data('id');
                 let name = $(this).data('name');
                 let clickedElement = $(this); // Store reference to the clicked element
                 Swal.fire({
                     title: 'Are you sure',
                     text: "You want to delete this "+name,
                     icon: 'warning',
                     showCancelButton: true,
                     cancelButtonText: 'cancel',
                     confirmButtonText: 'yes',
                     customClass: {
                        confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                        cancelButton: 'btn btn-outline-danger ms-3'    // Define your custom class for the cancel button
                    },
                    buttonsStyling: false
                 }).then((result) => {
                     console.log(result);
                     if (result.value) {
                        var url = '/banificiary-delete/' + id;
                         $.ajax({
                            url: url,
                     type: 'DELETE',
                     headers: {
                         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // If you are using CSRF protection
                     },
                     success: function (response) {
                         // Handle successful deletion here
                         // For example, you can remove the deleted item from the DOM

                         toastr.info(response.message);
                         // clickedElement.closest('.q_options').remove();
                         clickedElement.parent().parent().parent().remove();

                     },
                     error: function (xhr, status, error) {
                         // Handle error, if any, during the deletion process

                         toastr.danger(error);
                     }
                 });
                     }
                 })
             });
         });

         //  <!----------------Delete Settlor------------>
         $(document).ready(function () {
            $(document).on('click', '.removeCreator', function () {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let clickedElement = $(this); // Store reference to the clicked element
                Swal.fire({
                    title: 'Are you sure',
                    text: "You want to delete this "+name,
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: 'cancel',
                    confirmButtonText: 'yes',
                    customClass: {
                        confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                        cancelButton: 'btn btn-outline-danger ms-3'    // Define your custom class for the cancel button
                    },
                    buttonsStyling: false
                }).then((result) => {
                    console.log(result);
                    if (result.value) {
                       var url = '/settlor-delete/' + id;
                        $.ajax({
                           url: url,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // If you are using CSRF protection
                    },
                    success: function (response) {
                        if (response.success) {
                        // Handle successful deletion here
                        toastr.info(response.message);
                        // clickedElement.closest('.q_options').remove();
                        clickedElement.parent().parent().parent().remove();
                        $('.AfterDeleteSettlor').removeClass('d-none')

                    $('.healthcareSattlor2').addClass('d-none');
                    // Disable input fields in all divs with the 'd-none' class
                    $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 :radio, .healthcareSattlor2 :checkbox').prop('disabled', true);

                    }else{
                        toastr.error(response.error);
                    }
                },
                    error: function (xhr, status, error) {
                        // Handle error, if any, during the deletion process

                        toastr.danger(error);
                    }
                });
                    }
                })
            });
        });


 //  <!----------------Delete Assets Delete------------>
         function deleteAssets(id, type,obj) {

            let clickedElement = $(obj); // Store reference to the clicked element
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this Asset",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                    confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                    cancelButton: 'btn btn-outline-danger ms-3'    // Define your custom class for the cancel button
                },
                buttonsStyling: false
            }).then((result) => {
                console.log(result);
                if (result.value) {
                   var url = '/ajax/asset-delete/' + id +'/'+type;
                    $.ajax({
                       url: url,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // If you are using CSRF protection
                },
                success: function (response) {
                    // Handle successful deletion here
                    // For example, you can remove the deleted item from the DOM

                    toastr.info(response.message);
                    // clickedElement.closest('.q_options').remove();
                    clickedElement.parent().parent().parent().remove();

                },
                error: function (xhr, status, error) {
                    // Handle error, if any, during the deletion process

                    toastr.danger(error);
                }
            });
                }
            })
        };

        //  <!----------------Delete Liabilities------------>
        function deleteLiabilities(id,obj) {

            let clickedElement = $(obj); // Store reference to the clicked element

            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this liability?",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                    confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                    cancelButton: 'btn btn-outline-danger ms-3'    // Define your custom class for the cancel button
                },
                buttonsStyling: false
            }).then((result) => {
                console.log(result);
                if (result.value) {
                   var url = '/ajax/liability-delete/' + id;
                    $.ajax({
                       url: url,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // If you are using CSRF protection
                },
                success: function (response) {
                    // Handle successful deletion here
                    // For example, you can remove the deleted item from the DOM

                    toastr.info(response.message);
                    // clickedElement.closest('.q_options').remove();
                    clickedElement.parent().parent().parent().remove();

                },
                error: function (xhr, status, error) {
                    // Handle error, if any, during the deletion process

                    toastr.danger(error);
                }
            });
                }
            })
        };
