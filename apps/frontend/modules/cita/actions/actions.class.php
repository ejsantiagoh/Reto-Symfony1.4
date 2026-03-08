<?php
class citaActions extends sfActions
{
  public function executeIndex(sfWebRequest $request)
  {
    $this->pager = new sfDoctrinePager('Cita', 10);
    $this->pager->setQuery(
      Doctrine_Query::create()
        ->from('Cita c')
        ->leftJoin('c.Medico m')
        ->leftJoin('c.Paciente p')
        ->orderBy('c.fecha DESC, c.hora DESC')
    );
    $this->pager->setPage($request->getParameter('page', 1));
    $this->pager->init();
    $this->citas = $this->pager->getResults();
  }

  public function executeNew(sfWebRequest $request)
  {
    $this->form = new CitaForm();
  }

  public function executeCreate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST));
    $this->form = new CitaForm();
    $this->processForm($request, $this->form);
    $this->setTemplate('new');
  }

  public function executeEdit(sfWebRequest $request)
  {
    $this->forward404Unless(
      $cita = Doctrine_Core::getTable('Cita')->find($request->getParameter('id'))
    );
    $this->form = new CitaForm($cita);
  }

  public function executeUpdate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST) || $request->isMethod(sfRequest::PUT));
    $this->forward404Unless(
      $cita = Doctrine_Core::getTable('Cita')->find($request->getParameter('id'))
    );
    $this->form = new CitaForm($cita);
    $this->processForm($request, $this->form);
    $this->setTemplate('edit');
  }

  public function executeDelete(sfWebRequest $request)
  {
    $request->checkCSRFProtection();
    $this->forward404Unless(
      $cita = Doctrine_Core::getTable('Cita')->find($request->getParameter('id'))
    );
    $cita->delete();
    $this->redirect('cita/index');
  }

  protected function processForm(sfWebRequest $request, sfForm $form)
  {
    $form->bind($request->getParameter($form->getName()), $request->getFiles($form->getName()));
    if ($form->isValid())
    {
      $form->save();
      $this->redirect('cita/index');
    }
  }
}