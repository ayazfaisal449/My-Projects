<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> MyEstateShield – USVI Wills & Trusts</title>

<style>
        .pdf-page {
             /*   width: 700px;*/
            /* Assuming standard A4 size (210mm x 297mm) */
            height: 130%;
            margin: 0 auto;
            padding: 10px;
            background-color: #fff;
            font-family: 'Times New Roman';
            text-align: justify;
            color: #000000;
            font-size: 16px !important;
            line-height:1.3;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo img {
            width: 100px;
        }

        .print-button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: hsl(118, 76%, 42%);
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;

            color: #000
        }


        #grantor {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            margin-left: 100px;
            color: hsl(118, 76%, 42%);

        }

        p {
            font-size: 16px !important;
            margin-bottom: 10px;
            text-align: justify;
        }
        h3,h4,h5 {
            text-align: justify;
            font-size: 16px !important;
        }
        #short-line-date{
        border-bottom: 1px solid #000000;
        display: inline-block;
 width: 15%;
    }
    #sky-color{
        color: #000000;

    }
    #left-p{
margin-left: 1px;
    }
    #straight-line{
        border-left: 1px solid #000000;
        border-radius:2px;
            height: 35%;
            position:absolute;
            left: 53%;
    }
    #signature{
        border-bottom: 1px solid #000000;
    display: inline-block;
    margin-top: 43px; /
    }
    #address{

        border-bottom: 1px solid #000000;
    display: inline-block;
    width: 55%; /* Adjust the width as needed */
    margin-top: 43px; /
    }
      .reject-button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: red;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
         .no-print {
                display: none;
            }
</style>
</head>
<body>
    <div class="pdf-page">
        <h1 style="text-align: center">DURABLE POWER OF ATTORNEY FOR FINANCIAL MANAGEMENT </h1>
        <p >
            <strong>WARNING TO PERSON EXECUTING THIS DOCUMENT - THE POWERS YOU GRANT BELOW CONTINUE TO BE EFFECTIVE SHOULD YOU BECOME DISABLED OR INCOMPETENT</strong>
        </p>
        <p><strong>CAUTION</strong>: This is an important legal document and upon proper execution will create a Durable Power This is an important legal document and upon proper execution will create a Durable Power of Attorney. This gives the person whom you designate as your Attorney-in-fact broad powers to handle your property during your lifetime, which may include powers to mortgage, sell, or otherwise dispose of any real or personal property without advance notice to you or approval by you.</p>
    <p>These powers will continue to exist even if you become disabled or incompetent. You do have the right to terminate or revoke the Power of Attorney and any or all powers granted within at any time up to the point of your incapacity.</p>

 <p>This document does not authorize anyone to make medical or other health care decisions. You may execute a health care proxy (also known as a health care or medical power of attorney) to do this.</p>
<p>If there is anything about this document that you do not understand, you should ask a lawyer to explain it to you.</p>
<p><strong>THIS DURABLE POWER OF ATTORNEY for financial management </strong> is given by me, <strong>{{$onboardbacis->creators[0]->settlor_name??''}}</strong>  (the
    "Principal"), presently of <strong>{{$onboardbacis->creators[0]->settlor_email??''}}</strong>, in the Territory of the U.S. Virgin Islands, on this <span id="short-line-date"></span> day of <span id="short-line-date"></span>. </p>
 <p><strong><u>Nature of Power</u></strong></p>
 <p>1.  THIS IS A DURABLE POWER OF ATTORNEY, and the authority of my Attorney-in-fact shall not terminate if I become disabled or incapacitated. </p>
 <p><strong> <u>Previous Power of Attorney</u></strong></p>
 <p>2. <strong>I REVOKE</strong> any previous durable power of attorney granted by me. </p>
 <p><strong><u>Attorney-in-fact</u></strong></p>
 <p>3. <strong>I APPOINT</strong> <span id="sky-color">
 @if ($financialAgent1s1)
  {{$financialAgent1s1->financial_agent_name??'AGENT#1'}},
  @else
    AGENT#1,
 @endif
 </span> presently of
  {{-- <span id="sky-color">
 @if ($financialAgent1s1)
  {{$financialAgent1s1->financial_agent_name??'AGENT#1'}}
  @else
    AGENT#1
 @endif
 ,</span>  --}}
 <span id="sky-color">
 @if ($financialAgent1s1)
  {{$financialAgent1s1->financial_agent_address??'AGENT#1, ADDRESS'}},
  @else AGENT#1, ADDRESS,@endif</span> to act as my Attorney in-fact. </p>
 <p><strong><u>Successor Attorney-in-fact</u></strong></p>
 <p>4. On the death, refusal or inability of <span id="sky-color">
@if ($financialAgent1s1)
  {{$financialAgent1s1->financial_agent_name??'AGENT#1'}}
  @else
    AGENT#1
 @endif
 </span>  to act or continue to act, I APPOINT
 <span id="sky-color">
 @if ($financialAgent2s1)
  {{$financialAgent2s1->financial_agent_name??'AGENT #2'}},
  @else
    AGENT #2,
 @endif

 </span> presently of <span id="sky-color">
   @if ($financialAgent2s1)
  {{$financialAgent2s1->financial_agent_address??'AGENT#2, ADDRESS'}},
  @else
    AGENT#2, ADDRESS,
 @endif</span> to act in place of
  <span id="sky-color">
  @if ($financialAgent1s1)
  {{$financialAgent1s1->financial_agent_name??'AGENT#1'}},
  @else
    AGENT#1,
 @endif</span> as my successor Attorney-in-fact. </p>

 <p><strong><u>My "Attorney-in-fact"</u></strong>

</p>
<p>5. I will refer to my Attorneys-in-fact and my successor Attorney-in-fact as my "Attorney-in-fact"</p>
<p><strong><u>Governing Law</u></strong></p>
<p>6. This document will be governed by the laws of the Territory of the U.S. Virgin Islands. Further, my Attorney-in-fact is directed to act in accordance with the laws of the Territory of the U.S. Virgin Islands at any time he or she may be acting on my behalf. </p>

 <p><strong><u>Liability of Attorney-in-fact</u></strong></p>
 <p>7. My Attorney-in-fact will not be liable to me, my estate, my heirs, successors or assigns for any action taken or not taken under this document, except for willful misconduct or gross negligence. A successor Attorney-in-fact will not be liable for acts of a prior Attorney-in-fact. </p>

 <p><strong><u>Effective Date</u></strong></p>
<p>8. This Power of Attorney will not come into effect unless and until: </p>
<ul>
    <p><strong>a.</strong> I am infirm, physically incapable of handling my financial affairs or mentally incapable of making reasonable judgments in respect of matters relating to all or any part of my estate; or </p>
    <p><strong>b.</strong> I declare in writing that it is my wish that this Power of Attorney come into effect</p>

</ul>
{{-- <div style="page-break-after: always;"></div> --}}
<p><strong><u>Determination of Incapacity</u></strong></p>
<p>9. THE WRITTEN DECLARATION of one (1) medical doctor licensed to practice in the Territory of the U.S. Virgin Islands that I am no longer capable of making reasonable judgments in respect of matters relating to all or any part of my estate will be conclusive proof of my infirmity or mental incapacity and that the Power of Attorney associated with this event shall become effective. If I am located outside of   U.S. Virgin Islands, then the written declaration of one (1) medical doctor licensed to practice in that jurisdiction will be conclusive proof of my infirmity or mental incapacity. In either case my Attorneys in-fact will have the authority to choose the physician. </p>
 <p><strong><u>Powers of Attorney-in-fact</u></strong></p>
 <p>10. My Attorney-in-fact has authority to do anything on my behalf that I may lawfully do by an attorney-infact (the "General Power"). </p>
 <p><strong><u>Specific Powers</u></strong></p>
 <p>11. Without restricting its generality in any way, the following power(s) are specifically included within the foregoing General Power:  </p>
 <div style="page-break-after: always;"></div>
 <p> <strong><u>Real Estate Transactions</u></strong> </p>
<p>a.<span id="left-p"> To deal with any interest I may have in real property and sign all documents on my behalf concerning my interest, including, but not limited to, real property I may subsequently acquire or receive. These powers include, but are not limited to, the ability to: </span></p>
 <p><span id="left-p">i.</span> <span id="left-p">Purchase, sell, exchange, accept as gift, place as security on loans, convey with or without covenants, rent, collect rent, sue for and receive rents, eject and remove tenants or other persons, to pay or contest taxes or assessments, control any legal claim in favor of or against me, partition or consent to partitioning, mortgage, charge, lease, surrender, manage or otherwise deal with real estate and any interest therein; and </span></p>

 <p><span id="left-p">ii.</span> <span id="left-p">Execute and deliver deeds, transfers, mortgages, charges, leases, assignments, surrenders, releases and other instruments required for any such purpose. </span></p>
<p><strong><u>Maintain Property and Make Investment</u></strong></p>
<p><span >b.</span> <span id="left-p">To retain any assets owned by me at the date this Durable Power of Attorney becomes effective, and the power to reinvest those assets in similar investments. In addition, my Attorney-in-fact may invest my assets in any new investments, of his or her choosing, regardless of whether or not they are authorized by any applicable legislation.</span></p>
{{-- <div style="page-break-after: always;"></div> --}}
<p><strong><u> Banking Transactions</u></strong></p>
<p><span >c.</span><span id="left-p"> To do any act that I can do through an Attorney-in-fact with a bank or other financial institution. This power includes, but is not limited to, the power to:</span></p>
 <p>i.<span id="left-p"> Open, maintain or close bank accounts (including, but not limited to, checking accounts, savings accounts, and certificates of deposit), brokerage accounts, retirement plan accounts, and other similar accounts with financial institutions:</span></p>
 <p>ii. <span id="left-p">Conduct any business with any banking or financial institution with respect to any of my accounts, including, but not limited to, making deposits and withdrawals, negotiating or endorsing any checks or other instruments with respect to any such accounts, obtaining bank statements, passbooks, drafts, money orders, warrants, and certificates or vouchers payable to me by any person, firm, corporation or political entity; </span></p>
 <p>iii.<span id="left-p"> Borrow money from any banking or financial institution if deemed necessary by my Attorney-in-fact, and to manage all aspects of the loan process, including the placement of security and the negotiation of terms; </span></p>
 <p>iv.<span id="left-p"> Perform any act necessary to deposit, negotiate, sell or transfer any note, security, or draft of the United States of America, including U.S. Treasury Securities; </span></p>

 <p>v.<span id="left-p"> Have access to any safe deposit box that I might own, including its contents; and  </span></p>
 <p>vi.<span id="left-p"> Create and deliver any financial statements necessary to or from any bank or financial institution.  </span></p>

<p><strong><u>Business Operating Transactions</u></strong></p>
<p>d.<span id="left-p"> To take any action my Attorney-in-fact deems necessary with any business that I may own or have an interest in by doing any act which can be done through an Attorney-in-fact. This power includes, but is not limited to, the power to execute, seal and deliver any instrument; participate in any legal business of any kind; execute partnership agreements and amendments; to incorporate, reorganize, consolidate, merge, sell, or dissolve any business; to elect or employ officers, directors and agents; and to exercise voting rights with respect to any stock I may own, either in person or by proxy. </span></p>

 <p><strong><u>Insurance Transactions</u></strong></p>
 <p>e.<span id="left-p"> To do any act that I can do through an Attorney-in-fact with any insurance policy. This power includes, but is not limited to, the power to pay premiums, start, modify or terminate policies, manage all cash payouts, borrow from insurers and third parties using insurance policies as collateral, and to change the beneficiaries on any insurance policies on my life. Unless my Attorney-in-fact was already a beneficiary of any policy before the signing of this document, my Attorney-in-fact cannot name himself or herself as a beneficiary of such policy. </span></p>
 {{-- <div style="page-break-after: always;"></div> --}}
 <p><strong><u>Claims and Litigation Matters</u></strong></p>
 <p>f.<span id="left-p"> To institute, maintain, defend, compromise, arbitrate or otherwise dispose of, any and all actions, suits, attachments or other legal proceedings for or against me. This power includes, but is not limited to, the power to: appear on my behalf, and the power to settle any claim against me in whichever forum or manner my Attorney-in-fact deems prudent, and to receive or pay any resulting settlement. </span></p>

 <p><strong><u>Tax Matters</u></strong></p>
 <p>g.<span id="left-p"></span> To act for me in all matters that affect my local, state and federal taxes and to prepare, sign, and file documents with any governmental body or agency, including, but not limited to, authority to: </p>
<p>    i. <span id="left-p">Prepare, sign and file income and other tax returns with federal, state, local and other governmental bodies, and to receive any refund checks; and </span></p>
<p>    ii. <span id="left-p">Obtain information or documents from any government or its agencies, and represent me in all tax matters, including the authority to negotiate, compromise, or settle any matter with such government or agency.  </span></p>
<p><strong><u>Government Benefits</u></strong></p>
<p>h.<span id="left-p"> To act on my behalf in all matters that affect my right to allowances, compensation and reimbursements properly payable to me by the Government of the United States or any agency or department thereof. This power includes, but is not limited to, the power to prepare, file, claim, defend or settle any claim on my behalf and to receive and manage, as my Attorney-in-fact sees fit, any proceeds of any claim. </span></p>
{{-- <div style="page-break-after: always;"></div> --}}
<p><strong><u>Retirement Benefit Transactions</u></strong></p>
<p>i.<span id="left-p"> To act for me and represent my interests in all matters affecting any retirement savings or pension plans I may have. This power includes, but is not limited to, the power to continue contributions, change contribution amounts, change investment strategies and options, move assets to other plans, receive and manage payouts, and add or change existing beneficiaries. My Attorney-in-fact cannot add himself or herself as a beneficiary unless he or she is already a designated beneficiary as of the signing of this document. </span></p>
 <p><strong><u>Family Care</u></strong></p>
 <p>j.<span id="left-p"> To make whatever expenditures are required for the maintenance, education, benefit, medical care and general advancement of me, my spouse and dependent children, and other persons that I have chosen or which I am legally required to support, any of which may include my Attorney-in-fact. This power includes, but is not limited to, the power to pay for housing, clothing, food, travel and other living costs. </span></p>
 <p><strong><u>Chattel and Goods Transactions</u></strong></p>
 <p>k.<span id="left-p"> To purchase, sell or otherwise deal with any type of personal property I may currently or in the future have an interest in. This includes, but is not limited to, the power to purchase, sell, exchange, accept as gift, place as security on loans, rent, lease, to pay or contest taxes or assessments, mortgage or pledge. </span></p>

 <p><strong><u>Estate Transactions</u></strong></p>
 <p>l.<span id="left-p"> To do any act that I can do through an Attorney-in-fact with regard to all matters that affect any trust, probate estate, conservatorship, or other fund from which I may receive payment as a beneficiary. This power includes the power to disclaim any interest which might otherwise be transferred or distributed to me from any other person, estate, trust, or other entity, as may be appropriate. However, my Attorney-in-fact cannot disclaim assets to which I would be entitled, if the result is that the disclaimed assets pass directly or indirectly to my Attorney-in-fact or my Attorney-in-fact's estate. </span></p>


 <p><strong><u>Living Trust Transactions</u></strong></p>
 <p>m.<span id="left-p"> To transfer any of my assets to the trustee of any revocable trust created by me, if such trust is in existence at the time of such transfer. This property can include real property, stocks, bonds, accounts, insurance policies or other property. </span></p>


 <p><strong><u>Gift Transactions</u></strong></p>
 <p>n.<span id="left-p"> To make gifts to my spouse, children, grandchildren, great grandchildren, and other family members on special occasions, including birthdays and seasonal holidays, including cash gifts, and to such other persons with whom I have an established pattern of giving (or if it is appropriate to make such gifts for estate planning and/or tax purposes), in such amounts as my Attorney in-fact may decide in his or her absolute discretion, having regard to all of the circumstances, including the gifts I made while I was capable of managing my own estate, the size of my estate and my income requirements. </span></p>
 <p><strong><u>Charity Transactions</u></strong></p>
 <p>o.<span id="left-p"> To continue to make gifts to charitable organizations with whom I have an established pattern of giving (or if it is appropriate to make such gifts for estate planning and/or tax purposes), in such amounts as my Attorney-in-fact may decide in his or her absolute discretion, having regard to all of the circumstances, including the gifts I made while I was capable of managing my own estate, the size of my estate and my income requirements.</span></p>


 <p><strong><u>Employ Required Professionals</u></strong></p>
 <p>p.<span id="left-p"> To appoint and employ any agents, servants, companions, or other persons, including nurses and other health care professionals for my care and the care of my spouse and dependent children, and accountants, attorneys, clerks, workers and others for the management, preservation and protection of my property and estate, at such compensation and for such length of time as my Attorney-in-fact considers advisable</span></p>
 <p><strong><u>Government Affairs, Personal Business Matters and General Authority</u></strong></p>
 <p>q.<span id="left-p"> To act on my behalf in all matters relating to local, state, and federal government affairs, as well as personal business matters. This authority includes, but is not limited to:</span></p>
 <p>1.<strong> Government Affairs:</strong> a)  Representing me before any local, state, or federal government agency or office b) Filing and managing any necessary documents, forms, or applications c) Paying taxes, fees, or other government-mandated charges d) Applying for and managing any government benefits or programs e) Handling any legal matters or disputes with government entities</p>
 <p>2.<strong> Personal Business Matters:</strong> a) Managing all utility accounts, including but not limited to electricity, gas, water, sewage, internet, and telecommunications b) Handling all subscription services, including but not limited to streaming services, periodicals, and memberships c) Managing and modifying insurance policies d) Dealing with financial institutions, including banks and credit card companies e) Accessing and managing online accounts and digital assets</p>
 <p>3.<strong> General Authority:</strong> a) Signing any necessary documents or contracts related to the above matters.</p>
 {{-- <div style="page-break-after: always;"></div> --}}
 <p><strong><u>Attorney-in-fact Compensation</u></strong></p>
 <p>12.<span id="left-p"> My Attorney-in-fact will receive no compensation except for the reimbursement of all out-of-pocket expenses associated with the carrying out of my wishes. </span></p>
 <p><strong><u>Co-owning of Assets and Mixing of Funds</u></strong></p>
 <p>13. <span id="left-p">Unless My Attorney-in-fact is my spouse, my attorney-in-fact, may not mix any funds owned by him or her in with my funds and all assets should remain separately owned if at all possible. </span></p>
 <p><strong><u>Personal Gain from Managing My Affairs</u></strong></p>
 <p>14. <span id="left-p">My Attorney-in-fact is not allowed to personally gain from any transaction he or she may complete on my behalf.</span></p>


 <p><strong><u>Delegation of Authority</u></strong></p>
 <p>15. <span id="left-p">My Attorney-in-fact may not delegate any authority granted under this document.  </span></p>
 <span style="page-break-after: always"></span>
 <p><strong><u>Attorney-in-fact Restrictions</u></strong></p>
 <p>16. <span id="left-p">This Power of Attorney is not subject to any conditions or restrictions other than those noted above. </span></p>



 <p><strong><u>Notice to Third Parties</u></strong></p>
 <p>17. <span id="left-p">Any third party who receives a valid copy of this Power of Attorney can rely on and act under it. A third party who relies on the reasonable representations of my Attorney-in-fact as to a matter relating to a power granted by this Power of Attorney will not incur any liability to the Principal or to the Principal's heirs, assigns, or estate as a result of permitting the Attorney-in-fact to exercise the authority granted by this Power of Attorney up to the point of revocation of this Power of Attorney. Revocation of this Power of Attorney will not be effective as to a third party until the third party receives notice and has actual knowledge of the revocation.  </span></p>


 <p><strong><u>Severability</u></strong></p>
 <p>18. <span id="left-p">If any part of any provision of this document is ruled invalid or unenforceable under applicable law, such part will be ineffective to the extent of such invalidity only, without in any way affecting the remaining parts of such provisions or the remaining provisions of this document. </span></p>
 <p><strong><u>Acknowledgment</u></strong></p>
 <p>19. <span id="left-p">I, <strong>{{$onboardbacis->creators[0]->settlor_name??''}}, </strong> being the Principal named in this Durable Power of Attorney hereby acknowledge: </span> </p>

<p style="margin-left: 4%;"><strong>a.</strong> I have read and understand the nature and effect of this Durable Power of Attorney;</p>

<p style="margin-left: 4%;"><strong>b.</strong> I recognize that this document gives my Attorney-in-fact broad powers over my assets, and that these powers will continue past the point of my incapacity;</p>


<p style="margin-left: 4%;"><strong>c.</strong> I am of legal age in the Territory of the U.S. Virgin Islands to grant a Durable Power of Attorney;</p>


<p style="margin-left: 4%;"><strong>d.</strong> I am voluntarily giving this Durable Power of Attorney and recognize that the powers given in this document will become effective as of the date of my incapacity or as specified within.</p>

 <div>
<p><strong>IN WITNESS WHEREOF </strong>I hereunto set my hand and seal in the Territory of the U.S. Virgin Islands, this <span id="short-line-date"></span> day of  <span id="short-line-date" style="margin-top: 30px;"></span></p>
<p> <strong>SIGNED, SEALED, AND DELIVERED</strong> in the presence of</p>
    {{-- <span id="straight-line"></span> --}}

    <span id="signature" style="width:594px;"></span> <br><span style="margin-top:10px ">SETTLOR <span>Principal</span></span>
    <div style="page-break-after: always;"></div>
    <p><strong>Witness Signature:</strong><span id="signature" style="width:464px;"></span></p>
    <p><strong>Witness Name:</strong><span id="signature" style="width:490px;"></span>      </p>
    <p><strong>Address:</strong><span id="signature" style="width:532px;"></span> <br>
        {{-- <span id="address"></span> --}}
    </p>
        <p><strong>Witness Signature:</strong><span id="signature" style="width:464px;"></span></p>
        <p><strong>Witness Name:</strong><span id="signature" style="width:490px;"></span>       </p>
        <p><strong>Address:</strong><span id="signature" style="width:532px;"></span> <br>
            {{-- <span id="address"></span> --}}
         </p>
</div>
  <h3 style="margin-top: 5%;"><u>NOTARY ACKNOWLEDGMENT</u></h3>
  <p><strong>UNITED STATES VIRGIN ISLANDS</strong></p>
  <p>JUDICIAL DIVISION OF </strong> <span id="signature" style="width: 419px;"></span></p>
  <p>The foregoing instrument was acknowledged before me this <span id="short-line-date"></span> day of <span id="short-line-date"></span> by <span><strong>{{$onboardbacis->creators[0]->settlor_name??''}}.</strong></span> <br>


<br>
<span id="signature" style="width: 594px"></span>
<br>
Notary Public in and for the United States Virgin Islands
</p>
<p>My commission expires: <span id="short-line-date" style="width: 431px"></span></p>
<!--********for Setlor 2-->
@if (count($onboardbacis->creators) > 1)
<div style="page-break-after: always;"></div>

<h1 style="text-align: center">DURABLE POWER OF ATTORNEY FOR FINANCIAL MANAGEMENT </h1>
        <p>
            <strong>WARNING TO PERSON EXECUTING THIS DOCUMENT - THE POWERS YOU GRANT BELOW CONTINUE TO BE EFFECTIVE SHOULD YOU BECOME DISABLED OR INCOMPETENT</strong>
        </p>
        <p><strong>CAUTION</strong>: This is an important legal document and upon proper execution will create a Durable Power This is an important legal document and upon proper execution will create a Durable Power of Attorney. This gives the person whom you designate as your Attorney-in-fact broad powers to handle your property during your lifetime, which may include powers to mortgage, sell, or otherwise dispose of any real or personal property without advance notice to you or approval by you.</p>
    <p>These powers will continue to exist even if you become disabled or incompetent. You do have the right to terminate or revoke the Power of Attorney and any or all powers granted within at any time up to the point of your incapacity.</p>

 <p>This document does not authorize anyone to make medical or other health care decisions. You may execute a health care proxy (also known as a health care or medical power of attorney) to do this.</p>
<p>If there is anything about this document that you do not understand, you should ask a lawyer to explain it to you.</p>
<p><strong>THIS DURABLE POWER OF ATTORNEY for financial management </strong> is given by me, <strong>

{{$onboardbacis->creators[1]->settlor_name??''}}

</strong>  (the
    "Principal"), presently of {{$onboardbacis->creators[1]->settlor_email??''}}, in the Territory of the U.S. Virgin Islands, on this <span id="short-line-date"></span> day of <span id="short-line-date"></span>. </p>
 <p><strong><u>Nature of Power</u></strong></p>
 <p>1.  THIS IS A DURABLE POWER OF ATTORNEY, and the authority of my Attorney-in-fact shall not terminate if I become disabled or incapacitated. </p>
 <p><strong> <u>Previous Power of Attorney</u></strong></p>
 <p>2. <strong>I REVOKE</strong> any previous durable power of attorney granted by me. </p>
 <p><strong><u>Attorney-in-fact</u></strong></p>
 <p>3. <strong>I APPOINT</strong> <span id="sky-color">
 @if ($financialAgent1s2)
  {{$financialAgent1s2->financial_agent_name??'AGENT#1'}},
  @else AGENT#1,@endif</span> presently  of,
 {{-- <span id="sky-color">
 @if ($financialAgent1s2)
  {{$financialAgent1s2->financial_agent_name??'AGENT#1'}}
  @else
    AGENT#1
 @endif
 ,</span> --}}
  <span id="sky-color">
 @if ($financialAgent1s2)
  {{$financialAgent1s2->financial_agent_address??'AGENT#1, ADDRESS'}}
  @else
    AGENT#1, ADDRESS
 @endif
 ,</span>  to act as my Attorney in-fact. </p>
 <p><strong><u>Successor Attorney-in-fact</u></strong></p>
 <p>4. On the death, refusal or inability of <span id="sky-color">
@if ($financialAgent1s2)
  {{$financialAgent1s2->financial_agent_name??'AGENT#1'}}
  @else
    AGENT#1
 @endif
 </span>  to act or continue to act, I APPOINT <span id="sky-color">
 @if ($financialAgent2s2)
  {{$financialAgent2s2->financial_agent_name??'AGENT #2'}},
  @else
    AGENT #2,
 @endif

 </span> presently of, <span id="sky-color">
   @if ($financialAgent2s2)
  {{$financialAgent2s2->financial_agent_address??'AGENT#2, ADDRESS'}},
  @else
    AGENT#2, ADDRESS,
 @endif</span> to act in place of <span id="sky-color">
  @if ($financialAgent1s2)
  {{$financialAgent1s2->financial_agent_name??'AGENT#1'}},
  @else
    AGENT#1,
 @endif</span> as my successor Attorney-in-fact. </p>
 <div style="page-break-after: always;"></div>
 <p><strong><u>My "Attorney-in-fact"</u></strong>

</p>
<p>5. I will refer to my Attorneys-in-fact and my successor Attorney-in-fact as my "Attorney-in-fact"</p>
<p><strong><u>Governing Law</u></strong></p>
<p>6. This document will be governed by the laws of the Territory of the U.S. Virgin Islands. Further, my Attorney-in-fact is directed to act in accordance with the laws of the Territory of the U.S. Virgin Islands at any time he or she may be acting on my behalf. </p>

 <p><strong><u>Liability of Attorney-in-fact</u></strong></p>
 <p>7. My Attorney-in-fact will not be liable to me, my estate, my heirs, successors or assigns for any action taken or not taken under this document, except for willful misconduct or gross negligence. A successor Attorney-in-fact will not be liable for acts of a prior Attorney-in-fact. </p>

 <p><strong><u>Effective Date</u></strong></p>
<p>8. This Power of Attorney will not come into effect unless and until: </p>
<ul>
     <p><strong>a.</strong> I am infirm, physically incapable of handling my financial affairs or mentally incapable of making reasonable judgments in respect of matters relating to all or any part of my estate; or </p>
     <p><strong>b.</strong> I declare in writing that it is my wish that this Power of Attorney come into effect</p>

</ul>
{{-- <div style="page-break-after: always;"></div> --}}
<p><strong><u>Determination of Incapacity</u></strong></p>
<p>9. THE WRITTEN DECLARATION of one (1) medical doctor licensed to practice in the Territory of the U.S. Virgin Islands that I am no longer capable of making reasonable judgments in respect of matters relating to all or any part of my estate will be conclusive proof of my infirmity or mental incapacity and that the Power of Attorney associated with this event shall become effective. If I am located outside of   U.S. Virgin Islands, then the written declaration of one (1) medical doctor licensed to practice in that jurisdiction will be conclusive proof of my infirmity or mental incapacity. In either case my Attorneys in-fact will have the authority to choose the physician. </p>
 <p><strong><u>Powers of Attorney-in-fact</u></strong></p>
 <p>10. My Attorney-in-fact has authority to do anything on my behalf that I may lawfully do by an attorney-infact (the "General Power"). </p>
 <p><strong><u>Specific Powers</u></strong></p>
 <p>11. Without restricting its generality in any way, the following power(s) are specifically included within the foregoing General Power:  </p>
 <div style="page-break-after: always;"></div>
 <p> <strong><u>Real Estate Transactions</u></strong> </p>
<p>a.<span id="left-p"> To deal with any interest I may have in real property and sign all documents on my behalf concerning my interest, including, but not limited to, real property I may subsequently acquire or receive. These powers include, but are not limited to, the ability to: </span></p>
 <p><span id="left-p">i.</span> <span id="left-p">Purchase, sell, exchange, accept as gift, place as security on loans, convey with or without covenants, rent, collect rent, sue for and receive rents, eject and remove tenants or other persons, to pay or contest taxes or assessments, control any legal claim in favor of or against me, partition or consent to partitioning, mortgage, charge, lease, surrender, manage or otherwise deal with real estate and any interest therein; and </span></p>

 <p><span id="left-p">ii.</span> <span id="left-p">Execute and deliver deeds, transfers, mortgages, charges, leases, assignments, surrenders, releases and other instruments required for any such purpose. </span></p>
<p><strong><u>Maintain Property and Make Investment</u></strong></p>
<p><span >b.</span> <span id="left-p">To retain any assets owned by me at the date this Durable Power of Attorney becomes effective, and the power to reinvest those assets in similar investments. In addition, my Attorney-in-fact may invest my assets in any new investments, of his or her choosing, regardless of whether or not they are authorized by any applicable legislation.</span></p>
<p><strong><u> Banking Transactions</u></strong></p>
<p><span >c.</span><span id="left-p"> To do any act that I can do through an Attorney-in-fact with a bank or other financial institution. This power includes, but is not limited to, the power to:</span></p>
 <p>i.<span id="left-p"> Open, maintain or close bank accounts (including, but not limited to, checking accounts, savings accounts, and certificates of deposit), brokerage accounts, retirement plan accounts, and other similar accounts with financial institutions:</span></p>
 <p>ii. <span id="left-p"> Conduct any business with any banking or financial institution with respect to any of my accounts, including, but not limited to, making deposits and withdrawals, negotiating or endorsing any checks or other instruments with respect to any such accounts, obtaining bank statements, passbooks, drafts, money orders, warrants, and certificates or vouchers payable to me by any person, firm, corporation or political entity; </span></p>
 <p>iii.<span id="left-p"> Borrow money from any banking or financial institution if deemed necessary by my Attorney-in-fact, and to manage all aspects of the loan process, including the placement of security and the negotiation of terms; </span></p>
 <p>iv.<span id="left-p"> Perform any act necessary to deposit, negotiate, sell or transfer any note, security, or draft of the United States of America, including U.S. Treasury Securities; </span></p>

 <p>v.<span id="left-p"> Have access to any safe deposit box that I might own, including its contents; and  </span></p>



 <p>vi.<span id="left-p"> Create and deliver any financial statements necessary to or from any bank or financial institution.  </span></p>

<p><strong><u>Business Operating Transactions</u></strong></p>
<p>d.<span id="left-p"> To take any action my Attorney-in-fact deems necessary with any business that I may own or have an interest in by doing any act which can be done through an Attorney-in-fact. This power includes, but is not limited to, the power to execute, seal and deliver any instrument; participate in any legal business of any kind; execute partnership agreements and amendments; to incorporate, reorganize, consolidate, merge, sell, or dissolve any business; to elect or employ officers, directors and agents; and to exercise voting rights with respect to any stock I may own, either in person or by proxy. </span></p>

 <p><strong><u>Insurance Transactions</u></strong></p>
 <p>e.<span id="left-p"> To do any act that I can do through an Attorney-in-fact with any insurance policy. This power includes, but is not limited to, the power to pay premiums, start, modify or terminate policies, manage all cash payouts, borrow from insurers and third parties using insurance policies as collateral, and to change the beneficiaries on any insurance policies on my life. Unless my Attorney-in-fact was already a beneficiary of any policy before the signing of this document, my Attorney-in-fact cannot name himself or herself as a beneficiary of such policy. </span></p>
 {{-- <div style="page-break-after: always;"></div> --}}
 <p><strong><u>Claims and Litigation Matters</u></strong></p>
 <p>f.<span id="left-p"> To institute, maintain, defend, compromise, arbitrate or otherwise dispose of, any and all actions, suits, attachments or other legal proceedings for or against me. This power includes, but is not limited to, the power to: appear on my behalf, and the power to settle any claim against me in whichever forum or manner my Attorney-in-fact deems prudent, and to receive or pay any resulting settlement. </span></p>

 <p><strong><u>Tax Matters</u></strong></p>
 <p>g.<span id="left-p"></span> To act for me in all matters that affect my local, state and federal taxes and to prepare, sign, and file documents with any governmental body or agency, including, but not limited to, authority to: </p>
<p>    i. <span id="left-p">Prepare, sign and file income and other tax returns with federal, state, local and other governmental bodies, and to receive any refund checks; and </span></p>
<p>    ii. <span id="left-p">Obtain information or documents from any government or its agencies, and represent me in all tax matters, including the authority to negotiate, compromise, or settle any matter with such government or agency.  </span></p>
<p><strong><u>Government Benefits</u></strong></p>
<p>h.<span id="left-p"> To act on my behalf in all matters that affect my right to allowances, compensation and reimbursements properly payable to me by the Government of the United States or any agency or department thereof. This power includes, but is not limited to, the power to prepare, file, claim, defend or settle any claim on my behalf and to receive and manage, as my Attorney-in-fact sees fit, any proceeds of any claim. </span></p>
{{-- <div style="page-break-after: always;"></div> --}}
<p><strong><u>Retirement Benefit Transactions</u></strong></p>
<p>i.<span id="left-p"> To act for me and represent my interests in all matters affecting any retirement savings or pension plans I may have. This power includes, but is not limited to, the power to continue contributions, change contribution amounts, change investment strategies and options, move assets to other plans, receive and manage payouts, and add or change existing beneficiaries. My Attorney-in-fact cannot add himself or herself as a beneficiary unless he or she is already a designated beneficiary as of the signing of this document. </span></p>
 <p><strong><u>Family Care</u></strong></p>
 <p>j.<span id="left-p"> To make whatever expenditures are required for the maintenance, education, benefit, medical care and general advancement of me, my spouse and dependent children, and other persons that I have chosen or which I am legally required to support, any of which may include my Attorney-in-fact. This power includes, but is not limited to, the power to pay for housing, clothing, food, travel and other living costs. </span></p>
 <p><strong><u>Chattel and Goods Transactions</u></strong></p>
 <p>k.<span id="left-p"> To purchase, sell or otherwise deal with any type of personal property I may currently or in the future have an interest in. This includes, but is not limited to, the power to purchase, sell, exchange, accept as gift, place as security on loans, rent, lease, to pay or contest taxes or assessments, mortgage or
     pledge. </span></p>
 <p><strong><u>Estate Transactions</u></strong></p>
 <p>l.<span id="left-p"> To do any act that I can do through an Attorney-in-fact with regard to all matters that affect any trust, probate estate, conservatorship, or other fund from which I may receive payment as a beneficiary. This power includes the power to disclaim any interest which might otherwise be transferred or distributed to me from any other person, estate, trust, or other entity, as may be appropriate. However, my Attorney-in-fact cannot disclaim assets to which I would be entitled, if the result is that the disclaimed assets pass directly or indirectly to my Attorney-in-fact or my Attorney-in-fact's estate. </span></p>


 <p><strong><u>Living Trust Transactions</u></strong></p>
 <p>m.<span id="left-p"> To transfer any of my assets to the trustee of any revocable trust created by me, if such trust is in existence at the time of such transfer. This property can include real property, stocks, bonds, accounts, insurance policies or other property. </span></p>


 <p><strong><u>Gift Transactions</u></strong></p>
 <p>n.<span id="left-p"> To make gifts to my spouse, children, grandchildren, great grandchildren, and other family members on special occasions, including birthdays and seasonal holidays, including cash gifts, and to such other persons with whom I have an established pattern of giving (or if it is appropriate to make such gifts for estate planning and/or tax purposes), in such amounts as my Attorney in-fact may decide in his or her absolute discretion, having regard to all of the circumstances, including the gifts I made while I was capable of managing my own estate, the size of my estate and my income requirements. </span></p>
 <p><strong><u>Charity Transactions</u></strong></p>
 <p>o.<span id="left-p"> To continue to make gifts to charitable organizations with whom I have an established pattern of giving (or if it is appropriate to make such gifts for estate planning and/or tax purposes), in such amounts as my Attorney-in-fact may decide in his or her absolute discretion, having regard to all of the circumstances, including the gifts I made while I was capable of managing my own estate, the size of my estate and my income requirements.</span></p>


 <p><strong><u>Employ Required Professionals</u></strong></p>
 <p>p.<span id="left-p"> To appoint and employ any agents, servants, companions, or other persons, including nurses and other health care professionals for my care and the care of my spouse and dependent children, and accountants, attorneys, clerks, workers and others for the management, preservation and protection of my property and estate, at such compensation and for such length of time as my Attorney-in-fact considers advisable</span></p>
 <p><strong><u>Government Affairs, Personal Business Matters and General Authority</u></strong></p>
 <p>q.<span id="left-p"> To act on my behalf in all matters relating to local, state, and federal government affairs, as well as personal business matters. This authority includes, but is not limited to:</span></p>
 <p>1.<strong> Government Affairs:</strong> a)  Representing me before any local, state, or federal government agency or office b) Filing and managing any necessary documents, forms, or applications c) Paying taxes, fees, or other government-mandated charges d) Applying for and managing any government benefits or programs e) Handling any legal matters or disputes with government entities</p>
 <p>2.<strong> Personal Business Matters:</strong> a) Managing all utility accounts, including but not limited to electricity, gas, water, sewage, internet, and telecommunications b) Handling all subscription services, including but not limited to streaming services, periodicals, and memberships c) Managing and modifying insurance policies d) Dealing with financial institutions, including banks and credit card companies e) Accessing and managing online accounts and digital assets</p>
 <p>3.<strong> General Authority:</strong> a) Signing any necessary documents or contracts related to the above matters.</p>
 {{-- <div style="page-break-after: always;"></div> --}}
 <p><strong><u>Attorney-in-fact Compensation</u></strong></p>
 <p>12.<span id="left-p"> My Attorney-in-fact will receive no compensation except for the reimbursement of all out-of-pocket expenses associated with the carrying out of my wishes. </span></p>
 <p><strong><u>Co-owning of Assets and Mixing of Funds</u></strong></p>
 <p>13. <span id="left-p">Unless My Attorney-in-fact is my spouse, my attorney-in-fact, may not mix any funds owned by him or her in with my funds and all assets should remain separately owned if at all possible. </span></p>

 <p><strong><u>Personal Gain from Managing My Affairs</u></strong></p>
 <p>14. <span id="left-p">My Attorney-in-fact is not allowed to personally gain from any transaction he or she may complete on my behalf.</span></p>


 <p><strong><u>Delegation of Authority</u></strong></p>
 <p>15. <span id="left-p">My Attorney-in-fact may not delegate any authority granted under this document.  </span></p>
 <p><strong><u>Attorney-in-fact Restrictions</u></strong></p>
 <p>16. <span id="left-p">This Power of Attorney is not subject to any conditions or restrictions other than those noted above. </span></p>



 <p><strong><u>Notice to Third Parties</u></strong></p>
 <p>17. <span id="left-p">Any third party who receives a valid copy of this Power of Attorney can rely on and act under it.
     A third party who relies on the reasonable representations of my Attorney-in-fact as to a matter relating to a power granted
     by this Power of Attorney will not incur any liability to the Principal or to the Principal's heirs, assigns, or estate as a result
      of permitting the Attorney-in-fact to exercise the authority granted by this Power of Attorney up to the point of revocation of
       this Power of Attorney. Revocation of this Power of Attorney will not be effective as to a third party until the third party
        receives notice and has actual knowledge of the revocation.  </span></p>


 <p><strong><u>Severability</u></strong></p>
 <p>18. <span id="left-p">If any part of any provision of this document is ruled invalid or unenforceable under applicable law, such part will be ineffective to the extent of such invalidity only, without in any way affecting the remaining parts of such provisions or the remaining provisions of this document. </span></p>
 <p><strong><u>Acknowledgment</u></strong></p>
 <p>19. <span id="left-p">I, <strong>
 @if (count($onboardbacis->creators) > 1)
{{$onboardbacis->creators[1]->settlor_name??''}},
@endif
  </strong> being the Principal named in this Durable Power of Attorney hereby acknowledge: </span> </p>

<p style="margin-left: 4%;"><strong>a.</strong> I have read and understand the nature and effect of this Durable Power of Attorney;</p>

<p style="margin-left: 4%;"><strong>b.</strong> I recognize that this document gives my Attorney-in-fact broad powers over my assets, and that these powers will continue past the point of my incapacity;</p>


<p style="margin-left: 4%;"><strong>c.</strong> I am of legal age in the Territory of the U.S. Virgin Islands to grant a Durable Power of Attorney;</p>


<p style="margin-left: 4%;"><strong>d.</strong> I am voluntarily giving this Durable Power of Attorney and recognize that the powers given in this document will become effective as of the date of my incapacity or as specified within.</p>

 <div>
<p><strong>IN WITNESS WHEREOF </strong>I hereunto set my hand and seal in the Territory of the U.S. Virgin Islands, this <span id="short-line-date"></span> day of  <span id="short-line-date" style="margin-top: 30px;"></span></p>
<p> <strong>SIGNED, SEALED, AND DELIVERED</strong> in the presence of</p>
    {{-- <span id="straight-line"></span> --}}

    <span id="signature" style="width:594px"></span> <br><span style="margin-top:10px ">SETTLOR <span>Principal</span></span>
    <div style="page-break-after: always;"></div>
    <p><strong>Witness Signature:</strong><span id="signature" style="width:464px;"></span></p>
    <p><strong>Witness Name:</strong><span id="signature" style="width:490px;"></span> </p>
    <p><strong>Address:</strong><span id="signature" style="width:532px;"></span> <br>
        {{-- <span id="address"></span> --}}
    </p>


        <p><strong>Witness Signature:</strong><span id="signature" style="width:464px;"></span></p>
        <p><strong>Witness Name:</strong><span id="signature" style="width:490px;"></span>       </p>
        <p><strong>Address:</strong><span id="signature" style="width:532px;"></span> <br>
            {{-- <span id="address"></span> --}}
         </p>



</div>
  <h3 style="margin-top: 5%;"><u>NOTARY ACKNOWLEDGMENT</u></h3>
  <p><strong>UNITED STATES VIRGIN ISLANDS</strong></p>
  <p>JUDICIAL DIVISION OF </strong> <span id="signature" style="width: 419px;"></span></p>
  <p>The foregoing instrument was acknowledged before me this <span id="short-line-date"></span> day of <span id="short-line-date"></span> by <span><strong>
  @if (count($onboardbacis->creators) > 1)
{{$onboardbacis->creators[1]->settlor_name}}.
@endif</strong></span> <br>
<br>
<span id="signature" style="width: 594px;"></span>
<br>
Notary Public in and for the United States Virgin Islands
</p>
<p>My commission expires: <span id="short-line-date"  style="width: 431px"></span></p>
@endif

</div>

<script>
        function printPage() {
            // Add 'no-print' class to the button
            document.querySelector('button').classList.add('no-print');

            // Call the print method
            window.print();
            // Remove the 'no-print' class after printing is done
            setTimeout(function () {
                document.querySelector('button').classList.remove('no-print');

            }, 1000); // Adjust the delay as needed
        }
    </script>
</body>
</html>
