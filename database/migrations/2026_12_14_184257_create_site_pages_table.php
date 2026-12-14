<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Seeds the three legal/info pages with the EXACT text that was
     * previously hardcoded in the blade views (both English and the
     * existing Albanian translation from resources/lang/sq.json), so this
     * migration makes them admin-editable without changing a single word
     * of what's currently live. The one deliberate change: the dynamic
     * route('contact') link inside Terms/Returns is now a plain "/contact"
     * href, since this content no longer passes through Blade's __() /
     * route() helpers — contact's URL is static and extremely unlikely to
     * change, so this is a safe one-time trade-off.
     */
    public function up(): void
    {
        Schema::create('site_pages', function (Blueprint $table) {
            $table->id();
            $table->string('key', 32)->unique();
            $table->longText('content_en');
            // Nullable: if a page is ever added later without an Albanian
            // translation yet, the storefront falls back to English rather
            // than showing a blank page.
            $table->longText('content_sq')->nullable();
            $table->timestamps();
        });

        DB::table('site_pages')->insert([
            [
                'key' => 'about',
                'content_en' => $this->aboutEn(),
                'content_sq' => $this->aboutSq(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'terms',
                'content_en' => $this->termsEn(),
                'content_sq' => $this->termsSq(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'returns',
                'content_en' => $this->returnsEn(),
                'content_sq' => $this->returnsSq(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_pages');
    }

    private function aboutEn(): string
    {
        return <<<'HTML'
<p class="text-lg leading-relaxed text-ink-800 font-medium mb-6">BONÉ was created with a simple purpose: to make high-quality activewear that empowers every movement. Designed by an active woman for women who move, BONÉ brings together performance, comfort, and confidence for every fitness journey.</p>
<p class="mb-4 text-muted">From your hardest training session to the walk home or coffee with a friend, BONÉ is designed to move with you. Thoughtful fabrics, considered fits, and versatile designs deliver performance and comfort through every workout and whatever comes next.</p>
<p class="text-muted">Designed in Europe. Built for movement. Designed for you.</p>
HTML;
    }

    private function aboutSq(): string
    {
        return <<<'HTML'
<p class="text-lg leading-relaxed text-ink-800 font-medium mb-6">BONÉ u krijua me një qëllim të thjeshtë: të bëjë veshje sportive cilësore që fuqizon çdo lëvizje. E dizajnuar nga një grua aktive për gratë që lëvizin, BONÉ bashkon performancën, rehatinë dhe besimin për çdo udhëtim fitnesi.</p>
<p class="mb-4 text-muted">Nga stërvitja jote më e vështirë deri te rruga për në shtëpi ose kafeja me një mike, BONÉ është dizajnuar për të lëvizur me ty. Pëlhura të menduara mirë, prerje të studiuara dhe dizajne të gjithanshme ofrojnë performancë dhe rehati gjatë çdo stërvitje dhe çdo gjëje që vjen më pas.</p>
<p class="text-muted">Dizajnuar në Evropë. E ndërtuar për lëvizje. E dizajnuar për ty.</p>
HTML;
    }

    private function termsEn(): string
    {
        return <<<'HTML'
<section>
    <h2 class="text-base font-semibold text-ink-900">1. General</h2>
    <p class="mt-2">These Terms &amp; Conditions apply to purchases made through the BONÉ online store. By placing an order, you agree to these terms.</p>
    <p class="mt-2">Nothing in these Terms limits any rights you may have under applicable consumer protection law.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">2. Orders and Pricing</h2>
    <p class="mt-2">All orders are subject to availability and acceptance by BONÉ.</p>
    <p class="mt-2">We make every effort to ensure that product descriptions, images, prices, and availability are accurate. We reserve the right to correct errors or inaccuracies and to cancel or refuse an order where a product is unavailable, an obvious pricing or technical error has occurred, or the order cannot reasonably be fulfilled.</p>
    <p class="mt-2">If payment has already been made for an order that we cancel, the amount paid will be refunded.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">3. Payments</h2>
    <p class="mt-2">Customers must provide accurate and complete billing, contact, and delivery information.</p>
    <p class="mt-2">Available payment methods will be displayed at checkout. For cash on delivery orders, payment must be made to the courier in accordance with the applicable delivery terms.</p>
    <p class="mt-2">BONÉ reserves the right to delay or cancel an order if payment cannot be confirmed or if the information provided is incomplete or inaccurate.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">4. Shipping</h2>
    <p class="mt-2">We aim to deliver orders within the estimated delivery timeframe provided at checkout or during order confirmation. Delivery times are estimates and may be affected by circumstances outside our reasonable control.</p>
    <p class="mt-2">Customers are responsible for providing complete and accurate delivery information. BONÉ is not responsible for delays resulting from incorrect or incomplete information provided by the customer.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">5. Returns, Exchanges and Refunds</h2>
    <p class="mt-2">Eligible purchases may be returned in accordance with applicable consumer protection law and our Returns Policy. Return eligibility, conditions, exchange fees, return costs, and refund procedures are explained on our Returns page.</p>
    <p class="mt-2">If a product is faulty, damaged, or incorrect due to our error, BONÉ will provide an appropriate remedy and cover applicable return costs in accordance with applicable law.</p>
    <p class="mt-2">Nothing in our Returns Policy or these Terms limits your mandatory consumer rights.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">6. Faulty, Damaged or Incorrect Products</h2>
    <p class="mt-2">If you receive a product that is faulty, damaged, or different from what you ordered, please contact BONÉ as soon as reasonably possible.</p>
    <p class="mt-2">Where BONÉ is responsible for the issue, we will cover the applicable return or exchange costs and provide an appropriate remedy in accordance with applicable consumer protection law.</p>
    <p class="mt-2">Nothing in this section limits your statutory rights regarding faulty or non-conforming goods.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">7. Refunds</h2>
    <p class="mt-2">Eligible refunds will be processed in accordance with applicable law after BONÉ has received the returned product or appropriate evidence that it has been returned.</p>
    <p class="mt-2">Refunds will normally be made using the original payment method where possible, unless another method is agreed with the customer.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">8. Intellectual Property</h2>
    <p class="mt-2">All content on the BONÉ website, including the BONÉ name, logo, branding, product photography, graphics, text, and other original content, is owned by or licensed to BONÉ and may not be copied, reproduced, distributed, or used for commercial purposes without prior permission.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">9. Limitation of Liability</h2>
    <p class="mt-2">BONÉ is not responsible for delays or failure to perform obligations caused by circumstances outside our reasonable control.</p>
    <p class="mt-2">To the extent permitted by applicable law, BONÉ will not be liable for indirect or consequential losses arising from the use of this website or the purchase of our products.</p>
    <p class="mt-2">Nothing in these Terms excludes or limits liability where doing so would be prohibited by applicable law or restricts a customer's mandatory consumer rights.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">10. Changes to These Terms</h2>
    <p class="mt-2">We may update these Terms &amp; Conditions from time to time to reflect changes to our business, services, or applicable legal requirements.</p>
    <p class="mt-2">The Terms applicable to an order will be those in effect when the order is placed.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">11. Contact and Business Information</h2>
    <p class="mt-2">Returns, exchanges, complaints, and questions regarding these Terms can be submitted through our <a href="/contact" class="font-medium text-accent-700 hover:text-accent-600">Contact Us</a> page.</p>
</section>
HTML;
    }

    private function termsSq(): string
    {
        return <<<'HTML'
<section>
    <h2 class="text-base font-semibold text-ink-900">1. Të përgjithshme</h2>
    <p class="mt-2">Këto Kushte të Përgjithshme zbatohen për blerjet e bëra përmes dyqanit online BONÉ. Duke bërë një porosi, ju pranoni këto kushte.</p>
    <p class="mt-2">Asgjë në këto Kushte nuk kufizon të drejtat që mund të keni sipas ligjit të zbatueshëm për mbrojtjen e konsumatorit.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">2. Porositë dhe Çmimet</h2>
    <p class="mt-2">Të gjitha porositë i nënshtrohen disponueshmërisë dhe pranimit nga BONÉ.</p>
    <p class="mt-2">Ne bëjmë çdo përpjekje për të siguruar që përshkrimet, imazhet, çmimet dhe disponueshmëria e produkteve të jenë të sakta. Ne ruajmë të drejtën të korrigjojmë gabime ose pasaktësi dhe të anulojmë ose refuzojmë një porosi kur një produkt nuk është i disponueshëm, ka ndodhur një gabim i dukshëm çmimi ose teknik, ose porosia nuk mund të plotësohet në mënyrë të arsyeshme.</p>
    <p class="mt-2">Nëse pagesa është bërë tashmë për një porosi që ne e anulojmë, shuma e paguar do të rimbursohet.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">3. Pagesat</h2>
    <p class="mt-2">Klientët duhet të japin informacion të saktë dhe të plotë faturimi, kontakti dhe dërgese.</p>
    <p class="mt-2">Metodat e pagesës në dispozicion do të shfaqen gjatë përfundimit të porosisë. Për porositë me pagesë në dorëzim, pagesa duhet t'i bëhet korrierit në përputhje me kushtet e zbatueshme të dërgesës.</p>
    <p class="mt-2">BONÉ ruan të drejtën të vonojë ose anulojë një porosi nëse pagesa nuk mund të konfirmohet ose nëse informacioni i dhënë është i paplotë ose i pasaktë.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">4. Dërgesa</h2>
    <p class="mt-2">Ne synojmë t'i dërgojmë porositë brenda afatit kohor të vlerësuar të dërgesës të dhënë gjatë përfundimit të porosisë ose gjatë konfirmimit të saj. Kohët e dërgesës janë vlerësime dhe mund të ndikohen nga rrethana jashtë kontrollit tonë të arsyeshëm.</p>
    <p class="mt-2">Klientët janë përgjegjës për dhënien e informacionit të plotë dhe të saktë të dërgesës. BONÉ nuk mban përgjegjësi për vonesat që rezultojnë nga informacioni i pasaktë ose i paplotë i dhënë nga klienti.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">5. Kthimet, Ndërrimet dhe Rimbursimet</h2>
    <p class="mt-2">Blerjet e pranueshme mund të kthehen në përputhje me ligjin e zbatueshëm për mbrojtjen e konsumatorit dhe Politikën tonë të Kthimeve. Kushtet e pranueshmërisë, kushtet, tarifat e ndërrimit, kostot e kthimit dhe procedurat e rimbursimit shpjegohen në faqen tonë të Kthimeve.</p>
    <p class="mt-2">Nëse një produkt ka defekt, është i dëmtuar ose i gabuar për shkak të gabimit tonë, BONÉ do të ofrojë një zgjidhje të përshtatshme dhe do të mbulojë kostot e zbatueshme të kthimit në përputhje me ligjin e zbatueshëm.</p>
    <p class="mt-2">Asgjë në Politikën tonë të Kthimeve ose në këto Kushte nuk kufizon të drejtat tuaja të detyrueshme si konsumator.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">6. Produkte me Defekt, të Dëmtuara ose të Gabuara</h2>
    <p class="mt-2">Nëse merrni një produkt që ka defekt, është i dëmtuar ose ndryshon nga ajo që keni porositur, ju lutemi kontaktoni BONÉ sa më shpejt të jetë e arsyeshme e mundur.</p>
    <p class="mt-2">Kur BONÉ është përgjegjëse për problemin, ne do të mbulojmë kostot e zbatueshme të kthimit ose ndërrimit dhe do të ofrojmë një zgjidhje të përshtatshme në përputhje me ligjin e zbatueshëm për mbrojtjen e konsumatorit.</p>
    <p class="mt-2">Asgjë në këtë seksion nuk kufizon të drejtat tuaja ligjore lidhur me mallrat me defekt ose jo-konform.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">7. Rimbursimet</h2>
    <p class="mt-2">Rimbursimet e pranueshme do të përpunohen në përputhje me ligjin e zbatueshëm pasi BONÉ të ketë marrë produktin e kthyer ose dëshmi të përshtatshme se është kthyer.</p>
    <p class="mt-2">Rimbursimet zakonisht do të bëhen duke përdorur metodën origjinale të pagesës kur është e mundur, përveç nëse bihet dakord për një metodë tjetër me klientin.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">8. Prona Intelektuale</h2>
    <p class="mt-2">I gjithë përmbajtja në faqen e internetit të BONÉ, duke përfshirë emrin BONÉ, logon, markën, fotografitë e produkteve, grafikat, tekstin dhe përmbajtjen tjetër origjinale, i përket ose është e licencuar për BONÉ dhe nuk mund të kopjohet, riprodhohet, shpërndahet ose përdoret për qëllime tregtare pa leje paraprake.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">9. Kufizimi i Përgjegjësisë</h2>
    <p class="mt-2">BONÉ nuk mban përgjegjësi për vonesat ose mosplotësimin e detyrimeve të shkaktuara nga rrethana jashtë kontrollit tonë të arsyeshëm.</p>
    <p class="mt-2">Në masën e lejuar nga ligji i zbatueshëm, BONÉ nuk do të jetë përgjegjëse për humbje indirekte ose pasuese që rrjedhin nga përdorimi i kësaj faqeje interneti ose blerja e produkteve tona.</p>
    <p class="mt-2">Asgjë në këto Kushte nuk përjashton apo kufizon përgjegjësinë kur kjo do të ishte e ndaluar nga ligji i zbatueshëm, ose kufizon të drejtat e detyrueshme të klientit si konsumator.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">10. Ndryshimet e Këtyre Kushteve</h2>
    <p class="mt-2">Ne mund t'i përditësojmë këto Kushte të Përgjithshme herë pas here për të pasqyruar ndryshimet në biznesin, shërbimet ose kërkesat ligjore të zbatueshme.</p>
    <p class="mt-2">Kushtet e zbatueshme për një porosi do të jenë ato në fuqi në momentin kur bëhet porosia.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">11. Kontakti dhe Informacioni i Biznesit</h2>
    <p class="mt-2">Kthimet, ndërrimet, ankesat dhe pyetjet lidhur me këto Kushte mund të dërgohen përmes faqes <a href="/contact" class="font-medium text-accent-700 hover:text-accent-600">Na Kontaktoni</a>.</p>
</section>
HTML;
    }

    private function returnsEn(): string
    {
        return <<<'HTML'
<section>
    <h2 class="text-base font-semibold text-ink-900">Return window</h2>
    <p class="mt-2">You may request a return for an eligible online purchase within 2-4 business days of delivery of your order, subject to applicable consumer protection law.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">Condition requirements</h2>
    <p class="mt-2">Items may be inspected for fit and suitability but should otherwise be returned unworn, unwashed, with original tags attached, and in their original condition.</p>
    <p class="mt-2">You may be responsible for any reduction in value caused by handling beyond what is reasonably necessary to inspect the item.</p>
    <p class="mt-2">For health and hygiene reasons, certain sealed products may not be eligible for return once unsealed, where permitted by applicable law.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">Return costs</h2>
    <p class="mt-2">For eligible change-of-mind returns, customers are responsible for return postage unless otherwise required by applicable law.</p>
    <p class="mt-2">If an item is faulty, damaged, or incorrect due to our error, BONÉ will cover the applicable return costs.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">Exchanges</h2>
    <p class="mt-2">If you would prefer to exchange an item, exchanges are subject to product and size availability.</p>
    <p class="mt-2">A postage fee applies:</p>
    <ul class="mt-2 list-disc space-y-2 pl-5">
        <li>Kosovo: €3</li>
        <li>Albania and North Macedonia: €7</li>
    </ul>
    <p class="mt-2">No exchange fee applies if the item is faulty, damaged, or incorrect due to our error.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">How to start a return or exchange</h2>
    <p class="mt-2">Contact us through the <a href="/contact" class="font-medium text-accent-700 hover:text-accent-600">Contact Us</a> page with your order number and whether you are requesting a return or exchange. We will provide the next steps and return instructions.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">Refunds</h2>
    <p class="mt-2">Once your return is received and approved, your refund will be processed using the original payment method where possible, or another agreed method.</p>
    <p class="mt-2">Refunds will be processed within the timeframe required by applicable consumer protection law.</p>
</section>
HTML;
    }

    private function returnsSq(): string
    {
        return <<<'HTML'
<section>
    <h2 class="text-base font-semibold text-ink-900">Afati i kthimit</h2>
    <p class="mt-2">Ju mund të kërkoni një kthim për një blerje online të pranueshme brenda 2-4 ditëve pune nga dorëzimi i porosisë suaj, në përputhje me ligjin e zbatueshëm për mbrojtjen e konsumatorit.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">Kërkesat e gjendjes</h2>
    <p class="mt-2">Artikujt mund të inspektohen për masë dhe përshtatshmëri, por përndryshe duhet të kthehen të pamveshur, të palarë, me etiketat origjinale të bashkangjitura dhe në gjendjen e tyre origjinale.</p>
    <p class="mt-2">Ju mund të jeni përgjegjës për çdo ulje të vlerës të shkaktuar nga trajtimi përtej asaj që është arsyeshmërisht e nevojshme për të inspektuar artikullin.</p>
    <p class="mt-2">Për arsye shëndetësore dhe higjienike, disa produkte të vulosura mund të mos jenë të pranueshme për kthim pasi të hapen, aty ku lejohet nga ligji i zbatueshëm.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">Kostot e kthimit</h2>
    <p class="mt-2">Për kthimet e pranueshme për ndryshim mendimi, klientët janë përgjegjës për postën e kthimit, përveç rasteve kur kërkohet ndryshe nga ligji i zbatueshëm.</p>
    <p class="mt-2">Nëse një artikull ka defekt, është i dëmtuar ose i gabuar për shkak të gabimit tonë, BONÉ do të mbulojë kostot e zbatueshme të kthimit.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">Ndërrimet</h2>
    <p class="mt-2">Nëse preferoni të ndërroni një artikull, ndërrimet i nënshtrohen disponueshmërisë së produktit dhe masës.</p>
    <p class="mt-2">Aplikohet një tarifë postare:</p>
    <ul class="mt-2 list-disc space-y-2 pl-5">
        <li>Kosovo: €3</li>
        <li>Albania and North Macedonia: €7</li>
    </ul>
    <p class="mt-2">Nuk aplikohet tarifë ndërrimi nëse artikulli ka defekt, është i dëmtuar ose i gabuar për shkak të gabimit tonë.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">Si të filloni një kthim ose ndërrim</h2>
    <p class="mt-2">Na kontaktoni përmes faqes <a href="/contact" class="font-medium text-accent-700 hover:text-accent-600">Na Kontaktoni</a> me numrin e porosisë suaj dhe nëse kërkoni një kthim apo ndërrim. Ne do t'ju ofrojmë hapat e mëtejshëm dhe udhëzimet e kthimit.</p>
</section>
<section>
    <h2 class="text-base font-semibold text-ink-900">Rimbursimet</h2>
    <p class="mt-2">Sapo kthimi juaj të merret dhe miratohet, rimbursimi juaj do të përpunohet duke përdorur metodën origjinale të pagesës kur është e mundur, ose një metodë tjetër të rënë dakord.</p>
    <p class="mt-2">Rimbursimet do të përpunohen brenda afatit kohor të kërkuar nga ligji i zbatueshëm për mbrojtjen e konsumatorit.</p>
</section>
HTML;
    }
};
