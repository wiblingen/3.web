<?php
if (!isset($_SESSION) || !is_array($_SESSION)) {
    session_id('wpsdsession');
    session_start();

    include_once $_SERVER['DOCUMENT_ROOT'].'/mmdvmhost/functions.php';    // MMDVMDash Functions
    include_once $_SERVER['DOCUMENT_ROOT'].'/config/language.php';        // Translation Code
    checkSessionValidity();
}
?>
<h3 style="text-align:left;font-weight:bold;margin:5px 0 2px 0;"><?php echo __( 'Service &amp; Process Status' );?></h3>
<div class="status-grid">
  <?php if (getFWstate()=='0' ) { ?>
  <div class='grid-item paused-mode-cell' title="Disabled">Firewall</div>
  <?php } else { ?>
  <div class="grid-item <?php getServiceStatusClass(getFWstate()); ?>">Firewall</div>
  <?php } ?>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('MMDVMHost')); ?>">MMDVMHost</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('DMRGateway')); ?>">DMRGateway</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('ircddbgatewayd')); ?>">ircDDBGateway (D-Star)</div>  
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('YSFGateway')); ?>">YSFGateway</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('YSF2DMR')); ?>">YSF2DMR</div>
  <?php if (getPSRState()=='0' ) { ?>
  <div class='grid-item disabled-mode-cell'>RF Remote Control</div>
  <?php } else { ?>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('/usr/local/sbin/pistar-remote',true)); ?>">RF Remote Control</div> 
  <?php } ?>
  <div class="grid-item <?php getServiceStatusClass(isSystemdServiceRunning("wpsd-nightly-tasks.timer")); ?>">WPSD Nightly Task Processor</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('NXDNGateway')); ?>">NXDNGateway</div> 
  <div class="grid-item <?php getServiceStatusClass(isSystemdServiceRunning('wpsd-running-tasks.timer')); ?>">WPSD Maintenance &amp; Diagnostics Service</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('NXDNParrot')); ?>">NXDNParrot</div> 
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('usr/sbin/vnstatd',true)); ?>">Network Metrics (vnstat)</div> 
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('APRSGateway')); ?>">APRSGateway</div>
  <div class="grid-item <?php getServiceStatusClass(isSystemdServiceRunning("wpsd-hostfile-update.timer")); ?>">WPSD Hostfile Update Service</div> 
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('YSFParrot')); ?>">YSFParrot</div>

  <div class="grid-item <?php getServiceStatusClass(autoAPenabled()); ?>">Auto AP</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('P25Gateway')); ?>">P25Gateway</div> 
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('P25Parrot')); ?>">P25Parrot</div> 
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('DAPNETGateway')); ?>">DAPNETGateway</div> 
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('timeserverd')); ?>">TimeServer (D-Star)</div>
  <?php if (getPSWstate()=='0' ) { ?>
  <div class='grid-item paused-mode-cell' title="Disabled">WPSD Services Watchdog</div>
  <?php } else { ?>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('/usr/local/sbin/pistar-watchdog',true)); ?>">WPSD Services Watchdog</div> 
  <?php } ?>

  <div class="grid-item <?php getServiceStatusClass(UPnPenabled()); ?>">UPnP</div>  
  <div class="grid-item <?php getServiceStatusClass(isSystemdServiceRunning('systemd-timesyncd.service'));  ?>">Time Sync Service</div>  
  <?php if (isDVmegaCast() == 0) { ?>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('NextionDriver'));  ?>">NextionDriver</div>  
  <?php } else { ?>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('castudp'));  ?>">DVMega Cast UDP Service</div>  
  <?php } ?>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('starnetserverd')); ?>">Starnet Server (D-Star)</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('DGIdGateway')); ?>">DGIdGateway</div> 
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('DMR2YSF')); ?>">DMR2YSF</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('YSF2P25')); ?>">YSF2P25</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('YSF2NXDN')); ?>">YSF2NXDN</div>
  <div class="grid-item <?php getServiceStatusClass(isProcessRunning('DMR2NXDN')); ?>">DMR2NXDN</div>
</div>

<br />
