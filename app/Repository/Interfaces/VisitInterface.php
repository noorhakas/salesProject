<?php

namespace App\Repository\Interfaces;

interface VisitInterface
{
     public function getUservisits($request);
     public function getvisitsByPlan($request);
	 
	 public function submitVisit($request);
	 public function updateVisitedVisit($request);
	 public function getvisitDtail($id);
	  public function getVisitCharts($request);
	  public function getAllVisits();
	  public function DrawVisitCountStatistics();
	  public function getVisitsByUserId($request);
	  public function createUnplannedVisit($request);
	  public function getAllVisitsByUserId($request);
    public function getCurrentVisits($request);
	public function getUserVisitStatictics($request);
	public function submitOfflineVisits($request);
	
    public function getUserVisitAndSalesStatictics($request);
	public function getVisitsForManager($request, array $subordinateIds);
 
   public function showVisitForManager($id, array $subordinateIds);

   public function createVisitForSubordinate($request, array $subordinateIds);
	 
}