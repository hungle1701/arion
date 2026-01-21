<?php
class widget_gallery extends \Elementor\Widget_Base {

    public function get_name() {
        return 'slide-gallery';
    }

    public function get_title() {
        return 'Gallery';
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return ['my-custom-widgets'];
    }

    public function get_keywords() {
        return ['gallery', 'image', 'slider', 'slick'];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Gallery Images', 'plugin-name' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'gallery_image',
            [
                'label' => __( 'Select Image', 'plugin-name' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'gallery_list',
            [
                'label' => __( 'Gallery Items', 'plugin-name' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [],
                'title_field' => '<img src="{{{ gallery_image.url }}}" style="width:50px;height:50px;object-fit:cover;border-radius:5px;">',
            ]
        );

        $this->end_controls_section();
    }

    public function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['gallery_list'] ) ) return;

        ?>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>

        <div class="logo-caro">
            <?php foreach ( $settings['gallery_list'] as $item ) : ?>
                <div class="logo-caro__item">
                    <img src="<?php echo esc_url( $item['gallery_image']['url'] ); ?>" alt="">
                </div>
            <?php endforeach; ?>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
        <script>
            jQuery(document).ready(function($){
    $('.logo-caro').slick({
        infinite: false,
        slidesToShow: 5.2,
        slidesToScroll: 1,
        arrows: false,
        dots: false,
        responsive: [
            {
                breakpoint: 1024,
                settings: { slidesToShow: 4 }
            },
            {
                breakpoint: 768,
                settings: { slidesToShow: 3 }
            },
            {
                breakpoint: 480,
                settings: { slidesToShow: 2 }
            }
        ]
    });
});

        </script>

        <?php
    }
}
