<?php
//
//namespace Axioma\SettingsBundle\Entity;
//
//use Doctrine\ORM\Mapping as ORM;
//use Symfony\Component\Validator\Constraints as Assert;
//use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
//use Doctrine\Common\Collections\ArrayCollection;
//
///**
// * @ORM\Entity
// * @ORM\Table(name="setting_types")
// */
//class SettingType
//{
//    /**
//     * @ORM\Id
//     * @ORM\Column(type="integer")
//     * @ORM\GeneratedValue(strategy="AUTO")
//     */
//    protected $id;
//
//    /**
//     * @var string
//     *
//     * @ORM\Column(name="title", type="string", length=255, nullable=false)
//     */
//    protected $title;
//
//    /**
//     * @ORM\OneToMany(targetEntity="Setting", mappedBy="poll", cascade={"persist"}, orphanRemoval=true)
//     * @ORM\OrderBy({"id" = "ASC"})
//     */
//    private $settings;
//
//    public function __construct()
//    {
//        $this->settings = new ArrayCollection();
//    }
//
//    /**
//     * Get ID
//     *
//     * @return int
//     */
//    public function getId()
//    {
//        return $this->id;
//    }
//
//    /**
//     * Set title
//     *
//     * @param string $title
//     * @return SettingType
//     */
//    public function setTitle($title)
//    {
//        $this->title = $title;
//
//        return $this;
//    }
//
//    /**
//     * Get title
//     *
//     * @return string
//     */
//    public function getTitle()
//    {
//        return $this->title;
//    }
//
//    /**
//     * @param $settings
//     * @return $this
//     */
//    public function setSettings($settings)
//    {
//        foreach ($settings as $i) {
//            $this->addSetting($i);
//        }
//
//        return $this;
//    }
//
//    /**
//     * @param Setting $setting
//     */
//    public function addSetting(Setting $setting)
//    {
//        $setting->setType($this);
//
//        $this->settings->add($setting);
//    }
//
//    /**
//     * @param Setting $setting
//     */
//    public function removeSetting(Setting $setting)
//    {
//        $this->settings->removeElement($setting);
//    }
//
//    /**
//     * @return \Doctrine\Common\Collections\ArrayCollection
//     */
//    public function getSettings()
//    {
//        return $this->settings;
//    }
//
//}