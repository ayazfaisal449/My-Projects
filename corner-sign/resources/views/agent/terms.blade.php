<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Terms & Services</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('portal/assets/img/apple-icon.png') }}">
        <link rel="icon" type="image/png" href="{{ asset('portal/assets/img/fav.png') }}">
        <style>
            body {
                background-color: #f8f9fa;
                font-family: "Poppins", sans-serif;
            }
            .navbar {
                background: #ffffff;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            }
            .navbar-brand img {
                height: 45px;
            }
            .hero-section {
                background: #e9edf0;
                color: #fff;
                padding: 80px 0;
                text-align: center;
            }
            .hero-section h1 {
                font-weight: 600;
                font-size: 2.5rem;
            }
            .hero-section p {
                font-size: 1.1rem;
                opacity: 0.9;
            }
            .terms-card {
                background: #fff;
                border-radius: 10px;
                padding: 40px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                margin-top: -60px;
                position: relative;
                z-index: 10;
            }
            h5 {
                font-weight: 600;
                margin-top: 30px;
                color: #333;
            }
            p {
                color: #555;
                line-height: 1.8;
            }
            footer {
                background: #ffffff;
                border-top: 1px solid #eaeaea;
                padding: 20px 0;
                text-align: center;
                color: #777;
                font-size: 0.9rem;
                margin-top: 60px;
            }
            .custom-size {
                font-size: 17px;
            }
            .custom-para-size {
                font-size: 15px;
            }
        </style>
    </head>
    <body>
        <!-- Header -->
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <a class="navbar-brand" href="{{ route('agent.dashboard') }}">
                    <img src="{{ asset('portal/assets/img/Logo.png') }}" alt="Company Logo" />
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                {{--
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item"><a href="/" class="nav-link">Home</a></li>
                        <li class="nav-item active">
                            <a href="#" class="nav-link">Terms & Services</a>
                        </li>
                        <li class="nav-item"><a href="/contact" class="nav-link">Contact</a></li>
                    </ul>
                </div>
                --}}
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container text-dark">
                <h1>Corner Sign, LLC Terms of Service Agreement</h1>
                <p>Please review our terms carefully before using our website or services.</p>
            </div>
        </section>

        <!-- Terms Content -->
        <div class="container">
            <div class="terms-card">
                <p>
                    These Terms of Service constitute a legally binding agreement (the “Agreement”) between you and Corner Sign LLC, its parents, subsidiaries, representatives, affiliates, officers and directors (collectively, “Corner
                    Sign,” “we,” “us” or “our”) governing your use of Corner Sign’s service platform, web applications, and mobile applications (collectively the “Corner Sign Platform”). This agreement binds all users of the Corner Sign
                    Platform, including all Agents and Drivers, as those categories of users are defined herein. Your providing your initials in spaces in this Agreement marked <b>USER’S INITIALS</b> in boldface type means you have read and
                    agree to the preceding paragraph(s).
                </p>

                <p class="font-weight-bolder custom-para-size">
                    PLEASE BE ADVISED THAT THIS AGREEMENT CONTAINS PROVISIONS THAT GOVERN HOW CLAIMS BETWEEN YOU AND CORNER SIGN CAN BE BROUGHT. THESE PROVISIONS WILL, WITH LIMITED EXCEPTION, REQUIRE YOU TO: (1) WAIVE YOUR RIGHT TO A JURY
                    TRIAL, AND (2) SUBMIT CLAIMS YOU HAVE AGAINST CORNER SIGN TO BINDING AND FINAL ARBITRATION ON AN INDIVIDUAL BASIS. YOU AGREE NOT TO ACT AS A PLAINTIFF OR CLASS MEMBER IN ANY CLASS, GROUP OR REPRESENTATIVE ACTION OR
                    PROCEEDING.
                </p>

                <h5>USER’S INITIALS ___________</h5>
                <p>
                    By entering into this Agreement, using, or accessing the Corner Sign Platform, you acknowledge that you understand this Agreement (including the dispute resolution and arbitration provisions) and accept all its terms.
                    <span class="font-weight-bolder custom-para-size">
                        IF YOU DO NOT AGREE TO BE BOUND BY THE TERMS AND CONDITIONS OF THIS AGREEMENT, YOU MAY NOT USE OR ACCESS THE CORNER SIGN PLATFORM OR ANY OF THE SERVICES PROVIDED THROUGH THE CORNER SIGN PLATFORM.
                    </span>
                </p>

                <h5 class="custom-size">The Corner Sign Platform</h5>
                <p>
                    Corner Sign is a service platform for real estate agents (“Agents”) to efficiently manage open house sign placements and retrievals for them. “Drivers” are individuals with motor vehicles who place open house signs at
                    the request of Agents and use the Corner Sign Platform to fulfill sign placement requests from Agents, and both parties can communicate and track progress in real time. For use of the Corner Sign Platform, Drivers must
                    log in using email/password or third-party authentication. Upon registration of their User Account, Drivers go through background checks and consent thereto.
                </p>

                <h5 class="custom-size">Modification to the Agreement</h5>
                <p>
                    Corner Sign reserves the right to modify the terms and conditions of this Agreement, including by changing or deleting existing terms or by adding new ones, and such modifications shall be binding on you upon your
                    acceptance of the modified Agreement. Continued use of the Corner Sign Platform after modifications to this Agreement shall constitute your acceptance of such modifications.
                </p>

                <h5 class="custom-size">Eligibility</h5>
                <p>
                    The Corner Sign Platform may only be used by individuals with the right and authority to enter this Agreement and are fully able and competent to satisfy the terms, conditions, and obligations herein. You may not allow
                    other people to use your user account, you agree that you are the sole authorized user of your user account, and you may not use your user account on behalf of any third party, except as otherwise expressly permitted by
                    Corner Sign. Each Driver or Agent may only create one User account.
                </p>

                <h5 class="custom-size">Your Information</h5>
                <p>
                    You agree to provide and maintain accurate, current, and complete Information and that we and other members of the public may rely on your information as accurate, current, and complete. Corner Sign does not assert any
                    ownership over your information; rather, as between you and Corner Sign, subject to the rights granted to Corner Sign in this Agreement, you retain full ownership of all your information and any intellectual property
                    rights, or other proprietary rights associated with your information.
                </p>

                <h5 class="custom-size">Sign Placement Activitie</h5>
                <p>
                    Drivers are responsible for verifying the placement instructions provided by Agents. Any signs that may be placed on private property, HOA-restricted areas, or public land without permission could result in fines,
                    removal of signs, or legal disputes. Agents must verify placement permissions and communicate them clearly to Drivers. As a Driver or Agent, you expressly agree that Corner Sign is not in any way legally responsible for
                    fines or legal disputes that may arise because of unauthorized sign placement.
                </p>
                <p>
                    You expressly acknowledge that any signs that obstruct a driver’s visibility could result in harm to others or result in legal consequences for which you are solely and exclusively responsible. Users are solely
                    responsible for ensuring that sign placement complies with all applicable traffic laws, safety laws, or any other applicable laws. Corner Sign expressly disclaims responsibility for any fines, fees, penalties, or
                    accidents relating to the placement of signs.
                </p>

                <h5 class="custom-size">Damage to Signs</h5>
                <p>
                    You acknowledge that signs may be damaged in transit, during actual placement, or by weather conditions after placement. Drivers are solely responsible for taking reasonable care in the transport and placement of signs.
                    Corner Sign is not responsible or liable for any sign damage, including whether damage may be caused by natural elements or actions of others.
                </p>

                <h5 class="custom-size">Lost or Stolen Signs</h5>
                <p>
                    Signs that are left unattended may be stolen or misplaced. Corner Sign is not responsible or liable signs lost, stolen, misplaced after placement. Agents are solely responsible for providing detailed, clear, and complete
                    sign retrieval instructions.
                </p>

                <h5 class="custom-size">Driver Representations, Warranties and Agreements</h5>
                <p>
                    As a Driver on the Corner Sign Platform, you represent, warrant, and agree that:
                </p>
                <ol type="a" class="pl-3">
                    <li>
                        You possess a valid driver’s license and are authorized and medically fit to operate a motor vehicle and will produce said drivers’ license for Corner Sign’s inspection on request;
                    </li>
                    <li>
                        You own, or have the legal right to operate, the vehicle you use when providing sign placement services;
                    </li>
                    <li>
                        You will not engage in reckless behavior while driving or otherwise providing sign placement services, operate a vehicle that is unsafe to drive, drive or operate a vehicle in an unsafe manner;
                    </li>
                    <li>
                        You agree that we may obtain information about you, including your criminal and driving records, and you agree to provide any further necessary authorizations to facilitate our access to such records during the
                        Agreement's term;
                    </li>
                    <li>
                        You have a valid policy of liability insurance (in coverage amounts consistent with all applicable legal requirements) that names or schedules you for the operation of the vehicle you use to provide sign placement
                        services. You agree to present evidence satisfactory to Corner Sign of such policy at our request;
                    </li>
                    <li>
                        Drivers must adhere to professional conduct guidelines;
                    </li>
                    <li>
                        You will add Corner Sign to all automobile insurance policies you have as an additional insured and will provide proof thereof by providing Corner Sign with a true and correct copy thereof; Certificates are not
                        sufficient proof; true and correct copies of said policies are required.
                    </li>
                </ol>
                <h5 class="custom-size">Intellectual Property</h5>
                <p>
                    All intellectual property rights in and to the Corner Sign Platform shall be owned by Corner Sign. These rights include database rights, inventions and patentable subject-matter, patents, copyright, design rights
                    (whether registered or unregistered), trademarks (whether registered or unregistered) and other similar rights wherever existing in the world together with the right to apply for protection of the same. All other
                    trademarks, logos, service marks, company or product names set forth in the Corner Sign Platform are the property of their respective owners. You acknowledge and agree that any questions, comments, suggestions, ideas,
                    feedback, or other information (“Submissions”) provided by you or on your behalf to us are non-confidential and shall become the sole property of Corner Sign. Corner Sign shall own exclusive rights, including all
                    intellectual property rights, and shall be entitled to the unrestricted use and dissemination of these Submissions for any purpose, commercial or otherwise, without acknowledgment or compensation to you. Except for the
                    explicit license grants hereunder, nothing in this Agreement shall be construed to transfer ownership of or grant a license under any intellectual property rights.
                </p>
                <p>
                    You acknowledge that Corner Sign is the owner and licensor of the Corner Sign Marks, including all goodwill associated therewith, and that your use of the Corner Sign Platform will confer no interest in or ownership of
                    the Corner Sign Marks in you but rather inures to the benefit of Corner Sign.
                </p>
                <h5 class="custom-size">Disclaimers</h5>
                <p>
                    Corner Sign does not provide transportation services, and Corner Sign is not a transportation carrier. Corner Sign is not a common carrier or public carrier.
                </p>
                <p>
                    The Corner Sign Platform is provided on an “as is” basis and without any warranty or condition, express, implied, or statutory. We do not guarantee or promise any specific results from the Corner Sign Platform.
                </p>
                <p>
                    Corner Sign is not responsible for the conduct, whether online or offline, of any user of the Corner Sign Platform.
                </p>
                <h5>USER’S INITIALS ___________</h5>
                <h5 class="custom-size">Indemnity</h5>
                <p>
                    You will indemnify and hold harmless and, at Corner Sign’s election, defend Corner Sign including its affiliates, subsidiaries, parents, successors and assigns, and each of its respective officers, directors, employees,
                    agents, or shareholders (collectively, the “Indemnified Parties”) from and against any claims, actions, suits, losses, costs, liabilities and expenses (including reasonable attorneys’ fees) relating to or arising out of
                    your use of the Corner Sign Platform.
                </p>
                <h5 class="custom-size">Waiver of Liability</h5>
                <p class="font-weight-bolder custom-para-size">
                    IN NO EVENT WILL CORNERSIGN, INCLUDING ITS AFFILIATES, SUBSIDIARIES, PARENTS, SUCCESSORS AND ASSIGNS, AND EACH OF ITS RESPECTIVE OFFICERS, MEMBERS, DIRECTORS, EMPLOYEES, AGENTS, OR SHAREHOLDERS (COLLECTIVELY “CORNERSIGN”
                    FOR PURPOSES OF THIS SECTION), BE LIABLE TO YOU FOR ANY GENERAL INCIDENTAL, SPECIAL, DIRECT, EXEMPLARY, PUNITIVE, CONSEQUENTIAL, OR INDIRECT DAMAGES (INCLUDING DAMAGES FOR DELETION, CORRUPTION, LOSS OF DATA, LOSS OF
                    PROGRAMS, FAILURE TO STORE ANY INFORMATION OR OTHER CONTENT MAINTAINED OR TRANSMITTED BY THE CORNER SIGN PLATFORM, SERVICE INTERRUPTIONS, OR FOR THE COST OF PROCUREMENT OF SUBSTITUTE SERVICES) ARISING OUT OF OR IN
                    CONNECTION WITH THE CORNER SIGN PLATFORM, CORNER SIGN SERVICES, OR THIS AGREEMENT.
                </p>
                <h5>USER’S INITIALS ___________</h5>
                <h5 class="custom-size">SECTION 1542 WAIVER</h5>
                <p class="custom-para-size">
                    YOU UNDERSTAND THAT THIS AGREEMENT INCLUDES A RELEASE OF ALL KNOWN AND UNKNOWN CLAIMS. IN GIVING THE RELEASE HEREIN, WHICH INCLUDES CLAIMS WHICH MAY BE UNKNOWN TO YOU AT PRESENT, YOU ACKNOWLEDGE THAT YOU HAVE READ,
                    UNDERSTAND, AND WAIVE THE PROVISIONS OF SECTION 1542 OF THE CALIFORNIA CIVIL CODE, WHICH READS AS FOLLOWS:
                </p>
                <p>
                    A GENERAL RELEASE DOES NOT EXTEND TO CLAIMS THAT THE CREDITOR OR RELEASING PARTY DOES NOT KNOW OR SUSPECT TO EXIST IN HIS OR HER FAVOR AT THE TIME OF EXECUTING THE RELEASE AND THAT, IF KNOWN BY HIM OR HER, WOULD HAVE
                    MATERIALLY AFFECTED HIS OR HER SETTLEMENT WITH THE DEBTOR OR RELEASED PARTY.
                </p>
                <p class="font-weight-bolder custom-para-size">
                    A GENERAL RELEASE DOES NOT EXTEND TO CLAIMS THAT THE CREDITOR OR RELEASING PARTY DOES NOT KNOW OR SUSPECT TO EXIST IN HIS OR HER FAVOR AT THE TIME OF EXECUTING THE RELEASE AND THAT, IF KNOWN BY HIM OR HER, WOULD HAVE
                    MATERIALLY AFFECTED HIS OR HER SETTLEMENT WITH THE DEBTOR OR RELEASED PARTY.
                </p>
                <h5>USER’S INITIALS ___________</h5>
                <h5 class="custom-size">NO DISCRIMINATION OR HARASSMENT</h5>
                <p class="font-weight-bolder custom-para-size">
                    CORNER SIGN, LLC DOES TOLERATE OR CONDONE ANY FORM OF HARASSMENT OR DISCRIMINATION BASED UPON A USER’S RACE, COLOR, RELIGION, GENDER, GENDER IDENTITY, PREGNANCY, ANCESTRY, CITIZENSHIP, AGE OR ANY OTHER CHARACTERISTIC,
                    DISABILITY, NATIONAL ORIGIN, OR ANY OTHER CHARACTERISTIC PROTECTED BY LOCAL, STATE OR FEDERAL LAW.
                </p>
                <h5 class="custom-size">EXECUTION:</h5>
                <h5 class="custom-size">CORNER SIGN, LLC</h5>
                <div class="mt-5">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <p><strong>BY:</strong> _____________________________</p>
                            <p><strong>DATED:</strong> ___________________________</p>
                            <p class="font-weight-bold mt-3">MANAGING MEMBER</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <p><strong>APPLICANT USER AGENT/DRIVER</strong></p>
                            <p><strong>BY:</strong> _____________________________</p>
                            <p><strong>DATED:</strong> ___________________________</p>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <p class="font-weight-bold text-uppercase mb-0">
                            Separate Dispute Resolution and Arbitration Agreement
                        </p>
                    </div>

                    <h5 class="custom-size">(a) Agreement to Binding Arbitration Between You and Corner Sign.</h5>
                    <p class="custom-size">
                        YOU AND CORNERSIGN MUTUALLY AGREE TO WAIVE THEIR RESPECTIVE RIGHTS TO RESOLUTION OF DISPUTES IN A COURT OF LAW BY A JUDGE OR JURY AND AGREE TO RESOLVE ANY DISPUTE BY ARBITRATION, as set forth below. This agreement to
                        arbitrate (“Arbitration Agreement”) is governed by the Federal Arbitration Act (“FAA”), 9 U.S.C. §§ 1-16, including both the FAA’s procedural and substantive provisions. If the FAA is inapplicable for any reason,
                        then this Arbitration Agreement is governed by the laws of the State of Delaware, including the procedural and substantive provisions of Del. Code tit. 10, § 5701 et seq., without regard to choice of law principles.
                        For the avoidance of doubt, a court may neither refuse to enforce this Arbitration Agreement, nor refuse to stay arbitration proceedings, pursuant to state law that is inconsistent with the FAA or Delaware law
                        (including, for example, pursuant to California Code of Civil Procedure § 1281.2(c).) This Arbitration Agreement survives after the Agreement terminates or your relationship with Corner Sign ends. ANY ARBITRATION
                        UNDER THIS AGREEMENT WILL TAKE PLACE ON AN INDIVIDUAL BASIS; CLASS ARBITRATIONS AND CLASS ACTIONS ARE NOT PERMITTED. Except as expressly provided below, this Arbitration Agreement applies to all Claims (defined
                        below) between you and Corner Sign (as defined above) as well as between you and our successors and assigns, employees, agents or shareholders. This Arbitration Agreement also applies to claims between you and Corner
                        Sign’s service providers, including but not limited to background check providers and payment processors; and such service providers shall be considered intended third-party beneficiaries of this Arbitration
                        Agreement.
                    </p>
                    <p class="custom-size">
                        Except as expressly provided below, ALL DISPUTES AND CLAIMS BETWEEN US (EACH A “CLAIM” AND COLLECTIVELY, “CLAIMS”) SHALL BE EXCLUSIVELY RESOLVED BY BINDING ARBITRATION. These Claims include, but are not limited to,
                        any dispute, claim or controversy, whether based on past, present, or future events, arising out of or relating to this Agreement and prior versions thereof (including the breach, termination, enforcement,
                        interpretation, or validity thereof), the Corner Sign Platform. All disputes concerning the arbitrability of a Claim (including disputes about the scope, applicability, enforceability, revocability, or validity of
                        the Arbitration Agreement) shall be decided by the arbitrator, except as expressly provided below.
                    </p>
                    <p class="custom-size">
                        BY AGREEING TO ARBITRATION, YOU UNDERSTAND THAT YOU AND CORNERSIGN ARE WAIVING THE RIGHT TO SUE IN COURT OR HAVE A JURY TRIAL FOR ALL CLAIMS, EXCEPT AS EXPRESSLY OTHERWISE PROVIDED IN THIS ARBITRATION AGREEMENT. This
                        Arbitration Agreement is intended to require arbitration of every claim or dispute that can lawfully be arbitrated, except for those claims and disputes which by the terms of this Arbitration Agreement are expressly
                        excluded from the requirement to arbitrate.
                    </p>
                    <h5>USER’S INITIALS ___________</h5>
                    <h5 class="custom-size">(b) Prohibition of Class Actions and Non-Individualized Relief.</h5>
                    <p class="custom-size">
                        YOU UNDERSTAND AND AGREE THAT YOU AND CORNERSIGN MAY EACH BRING CLAIMS IN ARBITRATION AGAINST THE OTHER ONLY IN AN INDIVIDUAL CAPACITY AND NOT ON A CLASS, COLLECTIVE ACTION, OR REPRESENTATIVE BASIS (“CLASS ACTION
                        WAIVER”). YOU UNDERSTAND AND AGREE THAT YOU AND CORNERSIGN BOTH ARE WAIVING THE RIGHT TO PURSUE OR HAVE A DISPUTE RESOLVED AS A PLAINTIFF OR CLASS MEMBER IN ANY PURPORTED CLASS, COLLECTIVE OR REPRESENTATIVE
                        PROCEEDING.
                    </p>
                    <p>
                        The arbitrator shall have no authority to consider or resolve any claim or issue any relief on any basis other than an individual basis. The arbitrator shall have no authority to consider or resolve any claim or
                        issue any relief on a class, collective, or representative basis. The arbitrator may award declaratory or injunctive relief only in favor of the individual party seeking relief and only to the extent necessary to
                        provide relief warranted by that party's individual claims.
                    </p>
                    <h5 class="custom-size">(c) Representative PAGA Waiver.</h5>
                    <p>
                        Notwithstanding any other provision of this Agreement or the Arbitration Agreement, to the fullest extent permitted by law: (1) you and Corner Sign agree not to bring a representative action on behalf of others under
                        the Private Attorneys General Act of 2004 (“PAGA”), California Labor Code § 2698 et seq., in any court or in arbitration, and (2) for any claim brought on a private attorney general basis, including under the
                        California PAGA, both you and Corner Sign agree that any such dispute shall be resolved in arbitration on an individual basis only (i.e., to resolve whether you have personally been aggrieved or subject to any
                        violations of law), and that such an action may not be used to resolve the claims or rights of other individuals in a single or collective proceeding (i.e., to resolve whether other individuals have been aggrieved or
                        subject to any violations of law) (collectively, “representative PAGA Waiver”).
                    </p>
                    <h5 class="custom-size">(d) Rules Governing Arbitration.</h5>
                    <p>
                        Any arbitration conducted pursuant to this Arbitration Agreement shall be administered by the AAA pursuant to its Consumer Arbitration Rules.
                    </p>
                    <p>
                        As part of the arbitration, both you and Corner Sign will have the opportunity for reasonable discovery of non-privileged information that is relevant to the Claim. Except as specified in subsections (b) and (c)
                        above, the arbitrator may award any individualized remedies that would be available in court. The arbitrator may award declaratory or injunctive relief only in favor of the individual party seeking relief and only to
                        the extent necessary to provide relief warranted by that party's individual claims. The arbitrator will provide a reasoned written statement of the arbitrator’s decision which shall explain the award given and the
                        findings and conclusions on which the decision is based.
                    </p>
                    <h5>USER’S INITIALS ___________</h5>
                    <h5 class="custom-size">(e) Binding Effect; Third-Party Beneficiaries.</h5>
                    <p>
                        This Arbitration Agreement shall be binding upon and shall include any claims brought by or against any third parties, including but not limited to your spouses, heirs, third-party beneficiaries and permitted
                        assigns, where their underlying claim(s) arise out of or relate to your 8 use of the Corner Sign Platform, Corner Sign Services, or Rideshare Services. To the extent that any third-party beneficiary to this Agreement
                        brings claims against a party, those claims shall also be subject to this Arbitration Agreement.
                    </p>
                    <p class="custom-size font-weight-bolder">Choice of Forum and Class-Action and Coordinated-Action Waiver for Non-Arbitrated Claims</p>
                    <p>
                        If claims do not proceed in arbitration, such claims may be brought and litigated individually. On an individual basis means that you cannot bring such claims as a class, collective, coordinated, consolidated, mass,
                        multi-plaintiff, joint, and/or representative action against Corner Sign, or otherwise seek to include your claims or case in a pending class, collective, coordinated, consolidated, mass, multi-plaintiff, joint,
                        and/or representative action against Corner Sign. No action brought by you may be consolidated or joined in any fashion with any other proceeding, except that the parties may agree to participate in a class-wide
                        settlement. The interpretation, enforceability, and validity of this paragraph shall be governed by the laws of the State of Delaware without regard to choice of law principles, and by any applicable federal law. If
                        Delaware law is inapplicable for any reason, then the interpretation, enforceability, and validity of this paragraph shall be governed by the law of the state where the court of competent jurisdiction deciding the
                        claims is located. If there is a final judicial determination that any part of this paragraph is unenforceable or unlawful for any reason, the unenforceable or unlawful portion shall be severed and severance shall
                        have no effect whatsoever on the enforceability, applicability, or validity of any other part of this Agreement, including without limitation the choice-of-forum provision in the preceding paragraph.
                    </p>
                    <h5 class="custom-size">Confidentiality</h5>
                    <p>You agree not to use any technical, financial, strategic, or other proprietary and confidential information relating to Corner Sign’s business, operations, and properties.</p>
                    <h5 class="custom-size">Relationship with Corner Sign</h5>
                    <p>
                        As a Driver or Agent using the Corner Sign Platform, you acknowledge and agree that you and Corner Sign are in a relationship that is solely of independent contracting parties. You and Corner Sign expressly agree
                        that:
                    </p>
                    <ol class="font-weight-bolder">
                        <li>This is not an employment agreement and does not create an employment relationship between you and Corner Sign;</li>
                        <li>
                            No joint venture, franchisor-franchisee, partnership, or agency relationship is intended or created by this Agreement. You have no authority to bind Corner Sign, and you will not hold yourself out as an employee,
                            agent or authorized representative of Corner Sign
                        </li>
                    </ol>
                    <h5>USER’S INITIALS ___________</h5>
                    <h5 class="custom-size">No Discrimination or Harassment.</h5>
                    <p>
                        Corner Sign does not tolerate or condone any form of harassment or discrimination based on a Platform user’s race, color, religion, sex, pregnancy, medical condition, sexual orientation, gender identity, national
                        origin, ancestry, citizenship, age, physical or mental disability, or any other characteristic protected by state or federal law.
                    </p>
                    <div class="mt-5 p-4 border rounded bg-white">
                        <div class="row text-start">
                            <div class="col-md-6 mb-4">
                                <h6 class="font-weight-bold mb-1">Corner Sign, LLC</h6>
                                <p class="mb-2">________________</p>
                                <p class="font-weight-bold mb-1">Managing Member</p>
                                <p class="mb-1">By: <span class="d-inline-block border-bottom" style="width: 180px;"></span></p>
                                <p>Date: <span class="d-inline-block border-bottom" style="width: 160px;"></span></p>
                            </div>

                            <div class="col-md-6 mb-4">
                                <h6 class="font-weight-bold mb-1">Corner Sign Application User</h6>
                                <p class="mb-2">________________</p>
                                <p class="font-weight-bold mb-1">Driver/Agent</p>
                                <p class="mb-1">By: <span class="d-inline-block border-bottom" style="width: 180px;"></span></p>
                                <p>Date: <span class="d-inline-block border-bottom" style="width: 160px;"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer>
            <div class="container">
                &copy; {{ date('Y') }} Corner Sign LLC. All rights reserved.
            </div>
        </footer>

        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
